<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\CarBrand;
use App\Models\CarModel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Car brands and their models, used for product fitment and the home page vehicle finder.
 */
class VehicleController extends Controller
{
    public function index()
    {
        $brands = CarBrand::withCount('models')->orderBy('position')->orderBy('id')->get();
        return view('panel.vehicle.index', compact('brands'));
    }

    public function storeBrand(Request $request)
    {
        CarBrand::create($this->brandData($request));
        return back()->with('success', 'برند اضافه شد');
    }

    public function updateBrand($id, Request $request)
    {
        $brand = CarBrand::findOrFail($id);
        $brand->update($this->brandData($request, $brand->id));
        return back()->with('success', 'برند ویرایش شد');
    }

    public function destroyBrand($id)
    {
        $brand = CarBrand::withCount('models')->findOrFail($id);
        if($brand->models_count > 0)
            return back()->with('danger', 'این برند مدل دارد؛ ابتدا مدل هایش را حذف کنید یا برند را غیرفعال کنید');
        $brand->delete();
        return back()->with('success', 'برند حذف شد');
    }

    public function models($id)
    {
        $brand = CarBrand::findOrFail($id);
        $models = $brand->models()->withCount('products')->get();
        return view('panel.vehicle.models', compact('brand', 'models'));
    }

    public function storeModel($id, Request $request)
    {
        $brand = CarBrand::findOrFail($id);
        $brand->models()->create($this->modelData($request, $brand->id));
        return back()->with('success', 'مدل اضافه شد');
    }

    public function updateModel($id, Request $request)
    {
        $model = CarModel::findOrFail($id);
        $model->update($this->modelData($request, $model->car_brand_id, $model->id));
        return back()->with('success', 'مدل ویرایش شد');
    }

    public function destroyModel($id)
    {
        $model = CarModel::withCount('products')->findOrFail($id);
        if($model->products_count > 0)
            return back()->with('danger', 'این مدل به محصولاتی وصل است؛ به جای حذف، غیرفعالش کنید');
        $model->delete();
        return back()->with('success', 'مدل حذف شد');
    }

    private function brandData(Request $request, $ignoreId = null)
    {
        $data = $this->validate($request, [
            'name' => ['required', 'max:60', Rule::unique('car_brands', 'name')->ignore($ignoreId)],
            'name_en' => 'nullable|max:60',
            'position' => 'nullable|integer|min:0|max:65535',
        ], [
            'name.required' => 'نام برند را وارد کنید',
            'name.unique' => 'این برند از قبل وجود دارد',
        ]);

        return [
            'name' => trim($data['name']),
            'name_en' => $data['name_en'] ?? null,
            'position' => (int) ($data['position'] ?? 0),
            'status' => $request->boolean('status'),
        ];
    }

    private function modelData(Request $request, $brandId, $ignoreId = null)
    {
        $data = $this->validate($request, [
            'name' => ['required', 'max:80', Rule::unique('car_models', 'name')->where('car_brand_id', $brandId)->ignore($ignoreId)],
            'position' => 'nullable|integer|min:0|max:65535',
        ], [
            'name.required' => 'نام مدل را وارد کنید',
            'name.unique' => 'این مدل برای این برند از قبل وجود دارد',
        ]);

        return [
            'name' => trim($data['name']),
            'position' => (int) ($data['position'] ?? 0),
            'is_popular' => $request->boolean('is_popular'),
            'status' => $request->boolean('status'),
        ];
    }
}
