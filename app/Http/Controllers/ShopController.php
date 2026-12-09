<?php

namespace App\Http\Controllers;

use App\Libraries\SchemaGenerator;
use App\Models\Attribute;
use App\Models\CarBrand;
use App\Models\CarModel;
use App\Models\Category;
use App\Models\Product;
use App\Models\Value;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * The shop: every product, filtered by search text, category, vehicle, price, attribute values,
 * stock and discount, sorted and paginated. Filters are plain query string parameters, so a
 * filtered list has its own url and works without javascript.
 */
class ShopController extends Controller
{
    const PER_PAGE = 24;

    const SORTS = [
        'newest' => 'جدیدترین',
        'cheapest' => 'ارزان‌ترین',
        'expensive' => 'گران‌ترین',
        'discount' => 'بیشترین تخفیف',
    ];

    public function index(Request $request)
    {
        $f = $this->filters($request);
        $sellingPrice = $this->sellingPriceSql();

        $products = Product::with('file.data', 'price', 'discount')
            ->select('products.*')
            ->selectRaw($sellingPrice.' as selling_price')
            ->when($f['q'] !== '', function($query) use ($f){ $this->search($query, $f['q']); })
            ->when($f['categories']->isNotEmpty(), function($query) use ($f){
                $ids = $f['categories']->flatMap(function($category){ return $category->descendantIds(); })->unique();
                $query->whereHas('categories', function($query) use ($ids){ $query->whereIn('categories.id', $ids); });
            })
            ->when($f['model'], function($query) use ($f){
                $query->whereHas('carModels', function($query) use ($f){ $query->where('car_models.id', $f['model']->id); });
            })
            ->when(! $f['model'] && $f['brand'], function($query) use ($f){
                $query->whereHas('carModels', function($query) use ($f){ $query->where('car_models.car_brand_id', $f['brand']->id); });
            })
            // values of one attribute widen the list (red or blue), different attributes narrow it (red and H4)
            ->when($f['values']->isNotEmpty(), function($query) use ($f){
                foreach($f['values']->groupBy('attribute_id') as $values){
                    $ids = $values->pluck('id');
                    $query->where(function($query) use ($ids){
                        $query->whereHas('values', function($query) use ($ids){ $query->whereIn('values.id', $ids); })
                            ->orWhereHas('variants.values', function($query) use ($ids){ $query->whereIn('values.id', $ids); });
                    });
                }
            })
            ->when($f['available'], function($query){ $query->where('products.quantity', '>', 0); })
            ->when($f['discount'], function($query){ $query->whereHas('discount'); })
            ->when($f['min'], function($query) use ($f, $sellingPrice){ $query->whereRaw($sellingPrice.' >= ?', [$f['min']]); })
            ->when($f['max'], function($query) use ($f, $sellingPrice){ $query->whereRaw($sellingPrice.' <= ?', [$f['max']]); })
            ->orderByRaw('products.quantity > 0 desc'); // what can be bought comes first

        switch($f['sort']){
            case 'cheapest':
                $products->orderByRaw('selling_price is null')->orderBy('selling_price');
                break;
            case 'expensive':
                $products->orderByRaw('selling_price is null')->orderByDesc('selling_price');
                break;
            case 'discount':
                $products->orderByRaw('('.$this->discountSql().') is null')->orderByRaw('('.$this->discountSql().') desc');
                break;
        }
        $products = $products->orderByDesc('products.id')->paginate(self::PER_PAGE)->withQueryString();

        $priceRange = Product::selectRaw("min($sellingPrice) as low, max($sellingPrice) as high")->first();
        $activeFilters = $this->activeFilters($request, $f);

        return view('shop', [
            'products' => $products,
            'f' => $f,
            'sorts' => self::SORTS,
            'categories' => Category::with('child.child')->where(function($query){
                $query->whereNull('parent_id')->orWhere('parent_id', 0);
            })->orderBy('coding')->get(),
            'brands' => CarBrand::with(['models' => function($query){
                $query->where('status', 1)->orderBy('position')->orderBy('name');
            }])->where('status', 1)->orderBy('position')->orderBy('id')->get(),
            'attributes' => $this->filterAttributes(),
            'priceRange' => $priceRange,
            'activeFilters' => $activeFilters,
            'listSchema' => SchemaGenerator::list($products),
        ]);
    }

    /** The query string, cleaned: anything that isn't a valid filter is ignored rather than an error. */
    private function filters(Request $request)
    {
        $ids = function($key) use ($request){
            return collect((array) $request->query($key))->filter(function($id){ return is_scalar($id) && ctype_digit((string) $id); })
                ->map(function($id){ return (int) $id; })->unique()->values();
        };
        $categoryIds = $ids('category');
        $valueIds = $ids('value');
        $model = ctype_digit((string) $request->query('model')) ? CarModel::with('brand')->where('status', 1)->find($request->query('model')) : null;
        $brand = $model ? $model->brand : (ctype_digit((string) $request->query('brand')) ? CarBrand::where('status', 1)->find($request->query('brand')) : null);
        $sort = (string) $request->query('sort');

        return [
            'q' => mb_substr(trim((string) (is_scalar($request->query('q')) ? $request->query('q') : '')), 0, 100),
            'categories' => $categoryIds->isEmpty() ? collect() : Category::whereIn('id', $categoryIds)->get(),
            'brand' => $brand,
            'model' => $model,
            'values' => $valueIds->isEmpty() ? collect() : Value::with('attribute')->whereIn('id', $valueIds)->get(),
            'min' => $this->amount($request->query('min')),
            'max' => $this->amount($request->query('max')),
            'available' => $request->boolean('available'),
            'discount' => $request->boolean('discount'),
            'sort' => array_key_exists($sort, self::SORTS) ? $sort : 'newest',
        ];
    }

    /** A price typed in tomans, with persian digits or thousands separators; null when empty. */
    private function amount($value)
    {
        if(! is_scalar($value))
            return null;
        $value = strtr((string) $value, ['۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9']);
        $value = preg_replace('/\D/', '', $value);
        return $value === '' ? null : (int) $value;
    }

    /** Every word has to be in the name or model, or be the product's car model or category. */
    private function search($query, $text)
    {
        $words = array_slice(array_values(array_filter(preg_split('/\s+/u', $text))), 0, 6);
        foreach($words as $word){
            $like = '%'.addcslashes($word, '%_\\').'%';
            $query->where(function($query) use ($like){
                $query->where('products.name', 'like', $like)
                    ->orWhere('products.model', 'like', $like)
                    ->orWhereHas('carModels', function($query) use ($like){ $query->where('car_models.name', 'like', $like); })
                    ->orWhereHas('categories', function($query) use ($like){ $query->where('categories.title', 'like', $like); });
            });
        }
    }

    /** The running discount percent of a product (the same one the product's discount relation picks). */
    private function discountSql()
    {
        $now = now()->format('Y-m-d H:i:s');
        return "select discounts.value from discounts where discounts.product_id = products.id and discounts.expire_at >= '$now' order by discounts.id desc limit 1";
    }

    /** What the customer pays: the cheapest current price (of the product or any of its variants) less the discount. */
    private function sellingPriceSql()
    {
        $price = 'select min(prices.value) from prices where prices.product_id = products.id and prices.end_at is null and prices.value > 0';
        return "(($price) * (100 - coalesce(({$this->discountSql()}), 0)) / 100)";
    }

    /** Attributes marked "show on filter" in the panel, with the values some product actually has. */
    private function filterAttributes()
    {
        $used = function($query){
            $query->whereIn('values.id', DB::table('product_value')->join('products', 'products.id', '=', 'product_value.product_id')
                ->whereNull('products.deleted_at')->select('product_value.value_id'))
                ->orWhereIn('values.id', DB::table('product_variant_value')->select('value_id'));
        };
        return Attribute::with(['values' => function($query) use ($used){ $query->where($used)->orderBy('id'); }])
            ->where('show_on_filter', 1)->orderBy('id')->get()
            ->filter(function($attribute){ return $attribute->values->isNotEmpty(); })->values();
    }

    /** The chosen filters as chips, each with the url of the list without it. */
    private function activeFilters(Request $request, array $f)
    {
        $url = function(array $changes) use ($request){
            return rtrim($request->fullUrlWithQuery($changes + ['page' => null]), '?');
        };
        $without = function($key, $id = null) use ($request, $url){
            $value = $id === null ? null : collect((array) $request->query($key))->reject(function($v) use ($id){ return (int) $v === $id; })->values()->all();
            return $url([$key => $value ?: null]);
        };
        $chips = collect();
        if($f['q'] !== '')
            $chips->push(['label' => '«'.$f['q'].'»', 'url' => $without('q')]);
        foreach($f['categories'] as $category)
            $chips->push(['label' => $category->title, 'url' => $without('category', $category->id)]);
        if($f['model'])
            $chips->push(['label' => $f['model']->brand->name.' '.$f['model']->name, 'url' => $url(['brand' => null, 'model' => null])]);
        elseif($f['brand'])
            $chips->push(['label' => $f['brand']->name, 'url' => $without('brand')]);
        if($f['min'] || $f['max'])
            $chips->push(['label' => 'قیمت '.($f['min'] ? 'از '.number_format($f['min']).' ' : '').($f['max'] ? 'تا '.number_format($f['max']).' ' : '').'تومان',
                'url' => $url(['min' => null, 'max' => null])]);
        foreach($f['values'] as $value)
            $chips->push(['label' => optional($value->attribute)->name.': '.$value->value, 'url' => $without('value', $value->id)]);
        if($f['available'])
            $chips->push(['label' => 'فقط موجود', 'url' => $without('available')]);
        if($f['discount'])
            $chips->push(['label' => 'فقط تخفیف‌دار', 'url' => $without('discount')]);
        return $chips;
    }
}
