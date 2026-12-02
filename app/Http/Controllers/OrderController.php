<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'mobile' => 'required|numeric',
            'city' => 'required|string',
        ],[
            'name.required' => 'نام و نام خانوادگی را وارد کنید',
            'mobile.required' => 'شماره همراه خود را وارد کنید',
            'mobile.numeric' => 'شماره همراه را درست وارد کنید',
            'city.required' => 'لطفا شهر خود را به درستی وارد کنید',
            'city.string' => 'لطفا شهر خود را به درستی وارد کنید',
        ]);
        if($validator->fails()){
            return response()->json(['msg' => $validator->errors()->first(), 'class' => 'danger']);
        }

        $id = intval($request->id) - 12;
        $id = $id / 10;
        $product = Product::find($id);
        if(! $product)
            return response()->json(['msg' => 'خطایی رخ داد لطفا بعدا تلاش کنید', 'class' => 'danger']);

        $user = User::getByMobile($request->mobile);
        if(! $user)
            $user = User::add($request);
        $user->online_buys()->create([
            'product_id' => $product->id,
            'city' => $request->city
        ]);
        return response()->json(['msg' => "اطلاعات شما در سیستم ثبت گردید \n منتظر تماس کارشناسان ما باشید", 'class' => 'success']);
    }
}
