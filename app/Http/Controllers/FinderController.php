<?php

namespace App\Http\Controllers;

use App\Libraries\Helper;
use App\Models\CarBrand;
use App\Models\CarModel;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

/**
 * Results of the vehicle finder: products that fit the chosen brand/model, optionally in one
 * category (with its subcategories).
 */
class FinderController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'brand' => 'nullable|integer',
            'model' => 'nullable|integer',
            'category' => 'nullable|integer',
        ]);

        $model = $request->filled('model') ? CarModel::with('brand')->where('status', 1)->find($request->model) : null;
        $brand = $model ? $model->brand : ($request->filled('brand') ? CarBrand::where('status', 1)->find($request->brand) : null);
        $category = $request->filled('category') ? Category::find($request->category) : null;

        // nothing chosen: all products
        if(! $brand && ! $category)
            return redirect()->route('shop');
        // only a category was chosen: its own listing page is the right place
        if(! $brand && $link = Helper::link($category))
            return redirect()->to($link);

        $fits = function($query) use ($brand, $model){
            $query->when($model, function($query) use ($model){
                $query->whereHas('carModels', function($query) use ($model){ $query->where('car_models.id', $model->id); });
            })->when(! $model && $brand, function($query) use ($brand){
                $query->whereHas('carModels', function($query) use ($brand){ $query->where('car_models.car_brand_id', $brand->id); });
            });
        };
        $inCategory = function($query, $category){
            $ids = $category->descendantIds();
            $query->whereHas('categories', function($query) use ($ids){ $query->whereIn('categories.id', $ids); });
        };

        $products = Product::with('file.data', 'price', 'discount')
            ->where($fits)
            ->when($category, function($query) use ($category, $inCategory){ $inCategory($query, $category); })
            ->orderByDesc('quantity')->orderByDesc('id')
            ->paginate(24)->withQueryString();

        // finder categories that have products for the chosen vehicle, with counts, for the quick filter chips
        $categoryChips = collect();
        if($brand){
            $categoryChips = Category::where('in_finder', 1)->orderBy('coding')->get()
                ->map(function($chip) use ($fits, $inCategory){
                    $chip->total = Product::where($fits)->where(function($query) use ($chip, $inCategory){ $inCategory($query, $chip); })->count();
                    return $chip;
                })
                ->filter(function($chip){ return $chip->total > 0; })->values();
        }

        $vehicle = $model ? $model->name : optional($brand)->name;
        $title = trim((optional($category)->title ?? ($vehicle ? 'چراغ و قطعات' : '')).' '.$vehicle);

        return view('finder', [
            'products' => $products,
            'title' => $title,
            'selectedBrand' => $brand,
            'selectedModel' => $model,
            'selectedCategory' => $category,
            'categoryChips' => $categoryChips,
        ]);
    }
}
