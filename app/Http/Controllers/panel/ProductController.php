<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Libraries\FileManager;
use App\Libraries\Helper;
use App\Models\Attribute;
use App\Models\CarBrand;
use App\Models\Category;
use App\Models\FileModel;
use App\Models\Label;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Tag;
use App\Models\Value;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use PHPUnit\Exception;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $cats = Category::all();
        $carBrands = CarBrand::with('models')->orderBy('position')->orderBy('id')->get();

        $query = Product::withTrashed()
            ->with('categories', 'file.data', 'price', 'discount', 'carModels', 'variant_attributes')
            ->withCount('variants')
            ->orderByDesc('created_at');

        if($request->filled('q')){
            $q = '%'.trim($request->q).'%';
            $query->where(function($query) use ($q){
                $query->where('name', 'like', $q)->orWhere('model', 'like', $q);
            });
        }
        if($request->filled('cat')){
            $category = Category::withTrashed()->find($request->cat);
            if($category){
                $ids = $category->descendantIds();
                $query->whereHas('categories', function($query) use ($ids){
                    $query->whereIn('categories.id', $ids);
                });
            }
        }
        if($request->filled('model')){
            $query->whereHas('carModels', function($query) use ($request){ $query->where('car_models.id', $request->model); });
        }
        elseif($request->filled('brand')){
            $query->whereHas('carModels', function($query) use ($request){ $query->where('car_models.car_brand_id', $request->brand); });
        }
        if($request->input('fitment') === 'none')
            $query->doesntHave('carModels');
        if($request->input('type') === 'variable')
            $query->has('variant_attributes');
        elseif($request->input('type') === 'simple')
            $query->doesntHave('variant_attributes');
        if($request->input('status') === 'active')
            $query->whereNull('deleted_at');
        elseif($request->input('status') === 'inactive')
            $query->whereNotNull('deleted_at');

        $products = $query->paginate(20)->withQueryString();

        // price range of the variants of the listed variable products
        $variantPrices = DB::table('prices')
            ->whereIn('product_id', $products->pluck('id'))->whereNotNull('variant_id')->whereNull('end_at')
            ->whereIn('variant_id', function($query){ $query->select('id')->from('product_variants')->whereNull('deleted_at'); })
            ->selectRaw('product_id, MIN(value) as min_price, MAX(value) as max_price')
            ->groupBy('product_id')->get()->keyBy('product_id');

        return view('panel/product/index', compact('products', 'cats', 'carBrands', 'variantPrices'));
    }

    public function addImage(Request $request)
    {
        $product = Product::withTrashed()->find($request->product);
        if(! $product)
            return back()->with('danger', 'خطایی رخ داد');

        $images = explode(',', $request->images);

        $product->addImages($images);
        return back()->with('success' , 'اضافه شد');
    }

    public function create()
    {
        $cats = Category::all();
        $carBrands = CarBrand::with('models')->orderBy('position')->orderBy('id')->get();
        return view('panel/product/add', compact('cats', 'carBrands'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required',
            'category' => 'required|array|min:1',
            'category.*' => 'required|numeric|exists:categories,id',
            'quantity' => 'required|min:0',
            'detail' => 'nullable',
            'images' => 'required',
            'car_models' => 'nullable|array',
            'car_models.*' => 'integer|exists:car_models,id',
        ],[
            'title.required' => 'عنوان محصول را وارد کنید',
            'category.required' => 'انتخاب دسته بندی لازم است',
            'detail.required' => 'جزئیات محصول را وارد کیند',
            'images.required' => 'برای محصول عکس انتخاب کنید',
            'quantity.required' => 'تعداد موجود در انبار را مشخص کنید',
        ]);

        DB::beginTransaction();
        try{
            $product = Product::add($request);
            $product->categories()->sync($request->category);
            $product->carModels()->sync($request->input('car_models', []));
            $product->addMetaTag($request);
            $images = explode(',', $request->images);

            $product->addImages($images);

            $product->delete();

            DB::commit();
            // next step: values, combinations (e.g. color and socket), price and stock
            return redirect()->to('panel/products/attribute/'.$product->id)
                ->with('success', 'محصول جدید اضافه شد (غیرفعال). حالا ویژگی ها، قیمت و موجودی را تعیین کنید و سپس از لیست محصولات فعالش کنید.');
        }
        catch (\Exception $exception){
            DB::rollBack();
            return back()->withErrors($exception->getMessage());
        }

    }

    public function addAttribute($id)
    {
        $product = Product::withTrashed()->find($id);
        $attributes = Attribute::with('values')->get();
        $values = $product->values->pluck('id')->toArray();
        $variantAttributes = $product->variant_attributes->pluck('id')->all();
        $variants = $product->variants->mapWithKeys(function($variant){
            return [$variant->combination => [
                'active' => 1,
                'price' => optional($variant->price)->value,
                'quantity' => $variant->quantity,
            ]];
        });

        return view('panel.product.attribute', compact('attributes', 'product', 'values', 'variantAttributes', 'variants'));
    }

    public function removeAttribute($product_id, $id)
    {
        $product = Product::withTrashed()->find($product_id);
        $usedByVariant = $product->variants->contains(function($variant) use ($id){
            return $variant->values->contains('id', $id);
        });
        if($usedByVariant)
            return back()->with(['danger' => 'این مقدار در ترکیب های قیمت محصول استفاده شده است؛ ابتدا از بخش قیمت و موجودی حذفش کنید']);
        $product->values()->detach($id);
        return back()->with(['success' => 'removed  values']);

    }

    public function saveAttribute(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product' => 'required',
            'value' => 'required|array',
            'value.*' => 'required|numeric',
            'variant_attributes' => 'nullable|array',
            'variant_attributes.*' => 'numeric|exists:attributes,id',
            'variants' => 'nullable|array',
        ], [
            'value.required' => 'حداقل یک مقدار را انتخاب کنید',
        ]);

        if($validator->fails())
            throw new ValidationException($validator);

        $product = Product::withTrashed()->find($request->product);
        $values = array_map('intval', $request->value);
        $variantAttributes = array_values(array_unique(array_map('intval', $request->input('variant_attributes', []))));

        DB::beginTransaction();
        try{
            if($variantAttributes){
                // ticked values of the price-affecting attributes: value id => attribute id
                $valueAttribute = Value::whereIn('attribute_id', $variantAttributes)
                    ->whereIn('id', $values)->pluck('attribute_id', 'id');
                $missing = array_diff($variantAttributes, $valueAttribute->unique()->all());
                if($missing)
                    throw new \Exception('برای هر ویژگی که قیمت را تعیین می کند حداقل یک مقدار را تیک بزنید');

                $variants = [];
                foreach($request->input('variants', []) as $key => $row){
                    if(empty($row['active']))
                        continue;
                    // a combination has exactly one ticked value of every price-affecting attribute
                    $ids = array_map('intval', explode('-', $key));
                    $attributesOfIds = array_map(function($id) use ($valueAttribute){ return $valueAttribute[$id] ?? null; }, $ids);
                    if(in_array(null, $attributesOfIds, true) || count(array_unique($attributesOfIds)) != count($variantAttributes) || count($ids) != count($variantAttributes))
                        continue;

                    $price = str_replace([',', '،'], '', (string) ($row['price'] ?? ''));
                    $quantity = $row['quantity'] ?? 0;
                    if(! is_numeric($price) || $price <= 0)
                        throw new \Exception('قیمت همه ی ترکیب های فعال را وارد کنید');
                    if(! is_numeric($quantity) || $quantity < 0)
                        throw new \Exception('موجودی هر ترکیب باید عدد معتبر باشد');

                    $variants[ProductVariant::combinationKey($ids)] = ['values' => $ids, 'price' => $price, 'quantity' => $quantity];
                }
                if(sizeof($variants) == 0)
                    throw new \Exception('حداقل یک ترکیب را فعال کنید و قیمتش را وارد کنید');

                $product->addAttribute($values);
                $product->saveVariants($variantAttributes, $variants);
            }
            else{
                $product->addAttribute($values);
                if($product->isVariable())
                    $product->clearVariants();
            }

            DB::commit();
        }
        catch (\Exception $e){
            DB::rollBack();
            return back()->withInput()->with(['danger' => $e->getMessage()]);
        }

        return back()->with(['success' => 'ویژگی های محصول ذخیره شد']);
    }

    public function addPrice(Request $request)
    {
        DB::beginTransaction();
        try{
            $product = Product::withTrashed()->find($request->product);
            // a variable product is priced per combination; only its discount is set here
            if($product->isVariable() AND $request->filled('price')){
                DB::rollBack();
                return response()->json([
                    'code' => 0,
                    'msg' => 'قیمت این محصول بر اساس ترکیب ویژگی ها تعیین می شود؛ از صفحه «ویژگی ها، قیمت و موجودی» تغییر دهید',
                    'class' => 'error'
                ]);
            }
            if($request->has('price') AND $request->price != NULL)
                $product->addPrice($request->price);
            if($request->has('discount') AND $request->discount != NULL){
                $Jalalian = $request->expire_at.' 23:59:59';
                $dateTime = \Morilog\Jalali\CalendarUtils::createDatetimeFromFormat('Y-m-d H:i:s', $Jalalian)->format('Y-m-d H:i:s');
                $product->addDiscount($request->discount, $dateTime);
            }

            DB::commit();
            return response()->json([
                'code' => 100,
                'msg' => 'قیمت بروز شد',
                'class' => 'success'
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'code' => 0,
                'msg' => 'خطایی رخ داد',
                'class' => 'error'
            ]);
        }

    }

    public function edit($id)
    {
        $cats = Category::all();
        $product = Product::withTrashed()->with('metaTag', 'categories', 'carModels')->find($id);
        $carBrands = CarBrand::with('models')->orderBy('position')->orderBy('id')->get();
        return view('panel.product.edit', compact('product', 'cats', 'carBrands'));
    }

    public function update($id, Request $request)
    {
//        $request->offsetSet('flag', str_replace(' ', '-', $request->flag));

        $this->validate($request,[
            'title' => 'required',
            'category' => 'required|array|min:1',
            'category.*' => 'required|numeric|exists:categories,id',
            'detail' => 'nullable',
            'quantity' => 'required|min:0',
            'car_models' => 'nullable|array',
            'car_models.*' => 'integer|exists:car_models,id',
        ],[
            'title.required' => 'عنوان محصول را وارد کنید',
            'category.required' => 'انتخاب دسته بندی لازم است',
            'detail.required' => 'جزئیات محصول را وارد کیند',
            'flag.required' => 'پیوند یکتای محصول را وارد کنید',
            'flag.unique' => 'پیوند یکتای وارد شده از قبل وجود دارد',
            'meta_title.required' => 'متا تگ عنوان را وارد کنید',
            'description.required' => 'متاتگ توضیحات را وارد کنید',
            'quantity.required' => 'تعداد موجود در انبار را مشخص کنید',
        ]);
        $product = Product::withTrashed()->find($id);
        $product->edit($request);
        $product->categories()->sync($request->category);
        $product->carModels()->sync($request->input('car_models', []));
        if($product->metaTag){
            $product->editMetaTag($request);
        }
        else{
            $product->addMetaTag($request);
        }

        return back()->with('success' , 'ویرایش شد');
    }



    public function getImages($id)
    {
        $product = Product::withTrashed()->with('files')->find($id);
        $result = '';
        foreach($product->files as $file){
            $onclick = asset("panel/products/image/remove/".$file->id);
            $result .= '<div class="col-xs-6 col-sm-1 text-center" style="display:table;">
                        <a onclick="removeProductImage(`'.$onclick.'`)" style="position: absolute" href="javascript:void(0)">
                        <i class="fa fa-remove"></i></a>
                        <img src="'.Helper::image($file->data->url).'" width="80" height="80" >
                        <span style="display: table-row">'.(!is_null($file->data->size_id) ? $file->data->size->height.'*'.$file->data->size->width : '*').'</span>
                        </div>';

        }


        return $result;
    }

    public function removeImages($id)
    {
        FileModel::destroy($id);
        return back()->with('success' , 'فایل حذف شد');
    }

    public function destroy($id)
    {
        $product = Product::find($id);
        if(! $product)
            return back()->with('danger', 'خطا');
        $product->delete();
        return back()->with('success', 'حذف شد');
    }

    public function active($id)
    {
        $product = Product::withTrashed()->find($id);
        if(! $product)
            return back()->with('danger', 'خطا');
        $product->restore();
        return back()->with('success', 'فعال شد');
    }

    public function description($id)
    {
        $product = Product::withTrashed()->with('advantage')->find($id);
        return view('panel.product.description', compact('product'));
    }

    public function getWarranty($id)
    {
        $product = Product::withTrashed()->find($id);
        if(! $product)
            return response()->json(['code' => 404, 'msg' => 'محصول یافت نشد']);

        return response()->json(['code' => 100, 'warranty' => $product->warranty]);
    }

    public function saveWarranty(Request $request, $id)
    {
        $product = Product::withTrashed()->find($id);
        if(! $product)
            return response()->json(['code' => 404, 'msg' => 'محصول یافت نشد']);

        $product->update(['warranty' => $request->warranty]);

        return response()->json(['code' => 100, 'msg' => 'گارانتی ذخیره شد', 'class' => 'success']);
    }

    public function AddDescription(Request $request, $id)
    {
        $product = Product::withTrashed()->with('advantage')->find($id);
        if(! $product)
            return back()->with('danger', 'خطا');
        else{
            if($product->advantage){
                $product->advantage()->update([
                    'explain' => $request->text,
                    'type' => 'advantage'
                ]);
            }
            else{
                $product->advantage()->create([
                    'explain' => $request->text,
                    'type' => 'advantage'
                ]);
            }
            return redirect('panel/products')->with('success', 'توضیحات تکمیلی اضافه شد');
        }



    }

  	public function updateSort(Request $request){
      $data = json_decode($request->data, true);

      foreach($data as $item){
       	Product::where('id', $item['id'])->update([
        	'sort' => $item['value']
        ]);
      }
    }
}
