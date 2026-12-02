<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\NewProduct;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewProductController extends Controller
{
    public function index(){
        $products = NewProduct::orderByDesc('id')->paginate(25);
        return view('panel.new-product.index', compact('products'));
    }



    public function store(Request $request)
    {
        NewProduct::create([
            'name' => $request->name,
            'price' => $request->price,
        ]);

        $products = NewProduct::orderByDesc('id')->paginate(25);

        $view = \Illuminate\Support\Facades\View::make('panel.part.new-product', ['products' => $products])->render();

        return response()->json([
            'code' => 100,
            'class' => 'success',
            'msg' => 'محصول جدید اضافه شد',
            'data' => $view
        ]);
    }



    public function update($id, Request $request)
    {

        $product = NewProduct::findOrFail($id);

        $product->update([
            'price' => $request->price ?? $product->price,
            'available' => $request->available == 'true' ? 1 : 0,
        ]);

        $products = NewProduct::orderByDesc('id')->paginate(25);

        $view = \Illuminate\Support\Facades\View::make('panel.part.new-product', ['products' => $products])->render();

        return response()->json([
            'code' => 100,
            'class' => 'success',
            'msg' => "اطلاعات محصول آپدیت شد",
            'data' => $view
        ]);
    }
}
