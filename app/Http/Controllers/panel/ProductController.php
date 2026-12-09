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
use App\Models\MetaTag;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Tag;
use App\Models\Value;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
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
        if($request->input('type') === 'offer')
            $query->where(function($query){ $query->where('special_offer', 1)->orWhereHas('discount'); });
        elseif($request->input('type') === 'variable')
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

        $images = array_filter(explode(',', (string) $request->images));
        if(! $images)
            return back()->with('warning', 'عکسی انتخاب نشده است');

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
        // a product priced per combination gets its prices and stock on the attributes page
        if($request->boolean('variable'))
            $request->merge(['quantity' => 0, 'price' => null]);
        $request->merge(['flag' => $this->typedFlag($request)]);

        $this->validate($request, array_merge([
            'title' => 'required',
            'category' => 'required|array|min:1',
            'category.*' => 'required|numeric|exists:categories,id',
            'quantity' => 'required|integer|min:0',
            'detail' => 'nullable',
            'images' => 'required',
            'car_models' => 'nullable|array',
            'car_models.*' => 'integer|exists:car_models,id',
            'flag' => ['nullable', 'max:255', $this->uniqueFlag()],
        ], $this->pricingRules($request->boolean('variable') ? 'nullable' : 'required')), $this->formMessages());

        if(! $request->filled('flag'))
            $request->merge(['flag' => $this->flagFromTitle($request->title)]);

        DB::beginTransaction();
        try{
            $product = Product::add($request);
            $product->categories()->sync($request->category);
            $product->carModels()->sync($request->input('car_models', []));
            $product->addMetaTag($request);
            $images = explode(',', $request->images);

            $product->addImages($images);
            $this->savePricing($product, $request);

            // new products stay hidden until they are activated, unless asked otherwise
            if(! $request->boolean('publish'))
                $product->delete();

            DB::commit();
        }
        catch (ValidationException $exception){
            DB::rollBack();
            throw $exception;
        }
        catch (\Exception $exception){
            DB::rollBack();
            return back()->withInput()->withErrors($exception->getMessage());
        }

        $state = $request->boolean('publish') ? '' : ' (غیرفعال؛ برای نمایش در سایت از لیست محصولات فعالش کنید)';
        if($request->boolean('variable'))
            return redirect()->to('panel/products/attribute/'.$product->id)
                ->with('success', 'محصول ثبت شد'.$state.'. حالا ترکیب ها (مثلا رنگ و پایه) و قیمت و موجودی هر کدام را وارد کنید.');

        return redirect()->to('panel/products/edit/'.$product->id)->with('success', 'محصول ثبت شد'.$state);
    }

    /** Validation of the price / discount / warranty part of the product form. */
    private function pricingRules($price = 'nullable')
    {
        return [
            'price' => $price.'|string|max:40',
            'discount' => 'nullable|integer|between:1,99',
            'discount_until' => 'nullable|required_with:discount|string|max:20',
            'warranty' => 'nullable|string|max:2000',
        ];
    }

    private function formMessages()
    {
        return [
            'title.required' => 'عنوان محصول را وارد کنید',
            'category.required' => 'انتخاب دسته بندی لازم است',
            'images.required' => 'برای محصول عکس انتخاب کنید',
            'quantity.required' => 'تعداد موجود در انبار را مشخص کنید',
            'price.required' => 'قیمت محصول را وارد کنید (یا گزینه ی قیمت بر اساس ویژگی ها را بزنید)',
            'discount.between' => 'درصد تخفیف باید بین ۱ تا ۹۹ باشد',
            'discount_until.required_with' => 'تاریخ پایان تخفیف را وارد کنید',
            'flag.unique' => 'این پیوند یکتا مال محصول دیگری است',
            'flag.max' => 'پیوند یکتا خیلی طولانی است',
        ];
    }

    /** The typed flag as it is stored: spaces become dashes (see MetaTagTrait). */
    private function typedFlag(Request $request)
    {
        $flag = trim((string) $request->flag);
        return $flag === '' ? null : str_replace(' ', '-', $flag);
    }

    /** The flag is the product's url, so two products can't share one. */
    private function uniqueFlag(Product $product = null)
    {
        return Rule::unique('metatags', 'flag')->where('model_type', Product::class)
            ->ignore(optional(optional($product)->metaTag)->id);
    }

    /**
     * Flag for a product saved without one, made from its title: "چراغ جلو 206" → "چراغ-جلو-206".
     * Numbered ("-2", "-3", …) when another product already has it.
     */
    private function flagFromTitle($title, Product $product = null)
    {
        $base = trim(preg_replace(['~[/\\\\?#%&"\'<>]+~u', '~[\s-]+~u'], ['', '-'], (string) $title), '-');
        if($base === '')
            return null;

        $ignoreId = optional(optional($product)->metaTag)->id;
        $taken = function($flag) use ($ignoreId){
            return MetaTag::where('model_type', Product::class)->where('flag', $flag)
                ->when($ignoreId, function($query) use ($ignoreId){
                    $query->where('id', '!=', $ignoreId);
                })->exists();
        };

        $flag = $base;
        for($i = 2; $taken($flag); $i++)
            $flag = $base.'-'.$i;
        return $flag;
    }

    /**
     * Price (single-price products), discount and warranty from the product form.
     * A changed price starts a new price row; an emptied discount ends the running one.
     */
    private function savePricing(Product $product, Request $request)
    {
        if(! $product->isVariable() && $request->filled('price')){
            $price = $this->plainNumber($request->price);
            $current = $product->prices()->whereNull('variant_id')->first();
            $currentValue = $current ? ($current->value ?? $current->detail) : null;
            if((string) $currentValue !== (string) $price)
                $product->addPrice($price);
        }

        $discount = $product->discount;
        if($request->filled('discount')){
            $until = $this->jalaliEndOfDay($request->discount_until);
            if(! $until)
                throw ValidationException::withMessages(['discount_until' => 'تاریخ پایان تخفیف معتبر نیست؛ مثلا '.\Morilog\Jalali\Jalalian::now()->addDays(7)->format('Y/m/d')]);
            if(Carbon::parse($until)->isPast())
                throw ValidationException::withMessages(['discount_until' => 'تاریخ پایان تخفیف گذشته است']);
            if(! $discount || (int) $discount->value !== (int) $request->discount || $discount->expire_at != $until)
                $product->addDiscount((int) $request->discount, $until);
        }
        elseif($discount){
            // "expire_at >= now" counts the current second as running
            $discount->update(['expire_at' => Carbon::now()->subSecond()]);
        }

        $product->update(['warranty' => $request->warranty]);
    }

    /** "1,250,000" or Persian digits -> "1250000"; text such as «تماس بگیرید» is kept. */
    private function plainNumber($value)
    {
        $value = strtr(trim((string) $value), ['۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9']);
        $digits = str_replace([',', '،', ' '], '', $value);
        return is_numeric($digits) ? $digits : $value;
    }

    /** Jalali "1405-09-30" (or with slashes) -> "2026-12-21 23:59:59", null when invalid. */
    private function jalaliEndOfDay($date)
    {
        $date = str_replace('/', '-', $this->plainNumber($date));
        if(! preg_match('/^\d{4}-\d{1,2}-\d{1,2}$/', $date))
            return null;
        try{
            return \Morilog\Jalali\CalendarUtils::createDatetimeFromFormat('Y-m-d H:i:s', $date.' 23:59:59')->format('Y-m-d H:i:s');
        }
        catch (\Exception $e){
            return null;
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

    /** The "special offer" switch of the product list. */
    public function toggleOffer($id, Request $request)
    {
        $product = Product::withTrashed()->findOrFail($id);
        $product->update(['special_offer' => $request->boolean('status')]);

        $note = $product->special_offer
            ? 'به پیشنهاد ویژه اضافه شد'.($product->quantity > 0 ? '' : '؛ ولی تا موجود نشود نمایش داده نمی شود')
            : ($product->discount ? 'از انتخاب دستی خارج شد؛ ولی چون تخفیف فعال دارد همچنان در پیشنهاد ویژه است' : 'از پیشنهاد ویژه خارج شد');
        return response()->json(['code' => 100, 'class' => 'success', 'msg' => $note, 'status' => (bool) $product->special_offer]);
    }

    /** Price and discount modal of the product list. An empty field is left as it is; discount 0 ends the running one. */
    public function addPrice(Request $request)
    {
        $fail = function($msg){
            return response()->json(['code' => 0, 'msg' => $msg, 'class' => 'error']);
        };
        $product = Product::withTrashed()->find($request->product);
        if(! $product)
            return $fail('محصول پیدا نشد');

        $price = $request->filled('price') ? $this->plainNumber($request->price) : null;
        $discount = $request->filled('discount') ? $this->plainNumber($request->discount) : null;
        // a variable product is priced per combination; only its discount is set here
        if($product->isVariable() AND $price !== null)
            return $fail('قیمت این محصول بر اساس ترکیب ویژگی ها تعیین می شود؛ از صفحه «ویژگی ها، قیمت و موجودی» تغییر دهید');
        if($price === null AND $discount === null)
            return $fail('قیمت یا درصد تخفیف را وارد کنید');
        if($price !== null AND (mb_strlen($price) > 40 OR (is_numeric($price) AND $price <= 0)))
            return $fail('قیمت معتبر نیست');

        $until = null;
        if($discount !== null){
            if(! ctype_digit((string) $discount) OR (int) $discount > 99)
                return $fail('درصد تخفیف باید عددی بین ۱ تا ۹۹ باشد (۰ برای حذف تخفیف)');
            if((int) $discount > 0){
                $until = $this->jalaliEndOfDay($request->expire_at);
                if(! $until)
                    return $fail('تاریخ پایان تخفیف را درست وارد کنید؛ مثلا '.\Morilog\Jalali\Jalalian::now()->addDays(7)->format('Y/m/d'));
                if(Carbon::parse($until)->isPast())
                    return $fail('تاریخ پایان تخفیف گذشته است');
            }
        }

        DB::transaction(function() use ($product, $price, $discount, $until){
            if($price !== null){
                $current = $product->prices()->whereNull('variant_id')->whereNull('end_at')->first();
                $currentValue = $current ? ($current->value ?? $current->detail) : null;
                if((string) $currentValue !== (string) $price)
                    $product->addPrice($price);
            }
            if($discount !== null){
                // "expire_at >= now" counts the current second as running
                \App\Models\Discount::where('product_id', $product->id)->where('expire_at', '>=', Carbon::now())
                    ->update(['expire_at' => Carbon::now()->subSecond()]);
                if((int) $discount > 0)
                    $product->addDiscount((int) $discount, $until);
            }
        });

        $msg = $discount !== null && (int) $discount === 0 ? 'ذخیره شد؛ تخفیف محصول حذف شد' : 'قیمت و تخفیف ذخیره شد';
        session()->flash('success', $msg);
        return response()->json(['code' => 100, 'msg' => $msg, 'class' => 'success']);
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
        $product = Product::withTrashed()->with('metaTag')->findOrFail($id);
        $request->merge(['flag' => $this->typedFlag($request)]);

        $this->validate($request, array_merge([
            'title' => 'required',
            'category' => 'required|array|min:1',
            'category.*' => 'required|numeric|exists:categories,id',
            'detail' => 'nullable',
            'quantity' => 'required|integer|min:0',
            'images' => 'nullable|string',
            'car_models' => 'nullable|array',
            'car_models.*' => 'integer|exists:car_models,id',
            'flag' => ['nullable', 'max:255', $this->uniqueFlag($product)],
        ], $this->pricingRules()), $this->formMessages());

        if(! $request->filled('flag'))
            $request->merge(['flag' => $this->flagFromTitle($request->title, $product)]);

        DB::beginTransaction();
        try{
            $product->edit($request);
            $product->categories()->sync($request->category);
            $product->carModels()->sync($request->input('car_models', []));
            if($request->has('images'))
                $product->syncImages(explode(',', (string) $request->images));
            if($product->metaTag){
                $product->editMetaTag($request);
            }
            else{
                $product->addMetaTag($request);
            }
            $this->savePricing($product, $request);
            DB::commit();
        }
        catch (ValidationException $exception){
            DB::rollBack();
            throw $exception;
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
