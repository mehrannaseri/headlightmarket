<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TrackingOrderController extends Controller
{
    public function index()
    {
        return view('tracking-order', ['order' => null]);
    }



    public function show(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'factor_code' => 'required',
            'mobile' => 'required',
        ],[
            'factor_code.required' => 'لطفا شماره سفارش خود را وارد کنید',
            'mobile.required' => 'لطفا شماره موبایل خود را وارد کنید',
        ]);

        if($validator->fails()){
            return back()->withErrors($validator);
        }

        $order = Order::with('cart')->where('factor_code', $request->factor_code)
            ->where(function($query) use ($request){
                $query->whereJsonContains('customer->mobile', $request->mobile)
                    ->orWhereHas('cart', function($query) use ($request){
                        $query->whereHas('owner', function($query) use ($request){
                            $query->where('mobile', $request->mobile);
                        });
                    });
            })->first();

        if(! $order){
            return back()->withErrors( 'سفارش مورد نظر پیدا نشد. لطفا در وارد کردن شماره سفارش و شماره موبایل دقت کنید.');
        }

        return view('tracking-order', ['order' => $order]);


    }
}
