<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Specification;
use App\Models\Title;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class SpecificationController extends Controller
{
    public function index($id)
    {
        $titles = Title::orderBy('title')->get();
        $product = Product::withTrashed()->with('specifications.title')->find($id);
        if(! $product)
            return back();
        return view('panel.product.specification', compact('product', 'titles'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product' => 'required|integer',
            'title' => 'nullable|integer|exists:titles,id',
            'key' => 'required|string|max:191',
            'value' => 'required|string|max:191'
        ], [], [
            'title' => 'گروه',
            'key' => 'عنوان مشخصه',
            'value' => 'مقدار'
        ]);
        if($validator->fails())
            throw new ValidationException($validator);
        $product = Product::withTrashed()->find($request->product);
        if(! $product)
            return back()->with('danger', 'محصول پیدا نشد');
        // without a chosen group the row goes under the default one
        $titleId = $request->title ?: Title::firstOrCreate(['title' => Title::DEFAULT])->id;
        $product->specifications()->create([
            'title_id' => $titleId,
            'key' => trim($request->key),
            'value' => trim($request->value)
        ]);
        return back()->with('success', 'اضافه شد');
    }

    public function destroy($id)
    {
        $spec = Specification::find($id);
        if(! $spec)
            return back()->with('error', 'وجود ندارد');
        $spec->delete();
        return back()->with('success', 'حذف شد');
    }
}
