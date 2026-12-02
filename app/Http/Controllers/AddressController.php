<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class AddressController extends Controller
{
    public function store(Request $request)
    {
         $validation = Validator::make($request->all(), [
             'detail' => 'required',
             'zip_code' => 'required|numeric|min:10,max:10',
             'city' => 'required|exists:cities,id'

         ],[
             'detail.required' => 'آدرس خود را وارد کنید',
             'zip_code.required' => 'کد پستی معتبر وارد کنید',
             'zip_code.numeric' => 'فقط مجاز به وارد کردن عدد هستید',
             'zip_code.min' => 'طول کد پستی نامعتبر است',
             'zip_code.max' => 'طول کد پستی نامعتبر است',
             'city.required' => 'لطفا شهر را انتخاب کنید',
             'city.exists' => 'شهر انتخاب شده در محدوده نمی باشد',
         ]);

         if($validation->fails())
             return response()->json($validation->errors(), 422);

        $user = Auth::guard('customer')->user();
        $user->addresses()->create([
            'name' => $request->title,
            'zip_code' => $request->zip_code,
            'city_id' => $request->city,
            'detail' => $request->detail
        ]);


        $addressesList = View::make('part.addressList', ['addresses' => $user->addresses->sortByDesc('id')])->render();
        return response()->json(['code' => 100, 'addresses' => $addressesList, 'class' => 'success', 'msg' => 'آدرس جدید اضافه شد']);
    }
}
