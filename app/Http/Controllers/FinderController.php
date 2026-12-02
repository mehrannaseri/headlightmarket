<?php

namespace App\Http\Controllers;

use App\Models\CarBrand;
use App\Models\CarModel;
use App\Models\PartType;
use App\Models\Product;
use Illuminate\Http\Request;

/**
 * Results of the vehicle finder: products that fit the chosen brand/model, optionally of one part type.
 */
class FinderController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'brand' => 'nullable|integer',
            'model' => 'nullable|integer',
            'part' => 'nullable|integer',
        ]);

        $model = $request->filled('model') ? CarModel::with('brand')->where('status', 1)->find($request->model) : null;
        $brand = $model ? $model->brand : ($request->filled('brand') ? CarBrand::where('status', 1)->find($request->brand) : null);
        $part = $request->filled('part') ? PartType::where('status', 1)->find($request->part) : null;

        if(! $brand && ! $part)
            return redirect()->to('/#hlFinder');

        $fits = function($query) use ($brand, $model){
            $query->when($model, function($query) use ($model){
                $query->whereHas('carModels', function($query) use ($model){ $query->where('car_models.id', $model->id); });
            })->when(! $model && $brand, function($query) use ($brand){
                $query->whereHas('carModels', function($query) use ($brand){ $query->where('car_models.car_brand_id', $brand->id); });
            });
        };

        $products = Product::with('file.data', 'price', 'discount')
            ->where($fits)
            ->when($part, function($query) use ($part){ $query->where('part_type_id', $part->id); })
            ->orderByDesc('quantity')->orderByDesc('id')
            ->paginate(24)->withQueryString();

        // part types available for the chosen vehicle, with product counts, for the quick filter chips
        $partCounts = $brand
            ? Product::where($fits)->whereNotNull('part_type_id')
                ->selectRaw('part_type_id, COUNT(*) as total')->groupBy('part_type_id')->pluck('total', 'part_type_id')
            : collect();
        $partChips = PartType::active()->get()->filter(function($type) use ($partCounts){ return $partCounts->has($type->id); });

        $vehicle = $model ? $model->name : optional($brand)->name;
        $title = trim((optional($part)->name ?? ($vehicle ? 'چراغ و قطعات' : '')).' '.$vehicle);

        return view('finder', [
            'products' => $products,
            'title' => $title,
            'selectedBrand' => $brand,
            'selectedModel' => $model,
            'selectedPart' => $part,
            'partChips' => $partChips,
            'partCounts' => $partCounts,
        ]);
    }
}
