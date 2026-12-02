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
        $titles = Title::all();
        $product = Product::withTrashed()->with('specifications')->find($id);
        if(! $product)
            return back();
        return view('panel.product.specification', compact('product', 'titles'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product' => 'required',
            'key' => 'required',
            'value' => 'required'
        ]);
        if($validator->fails())
            throw new ValidationException($validator);
        $product = Product::withTrashed()->find($request->product);
        $product->specifications()->create([
            'title_id' => $request->title,
            'key' => $request->key,
            'value' => $request->value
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
