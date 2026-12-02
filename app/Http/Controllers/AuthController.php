<?php

namespace App\Http\Controllers;

use App\Http\Middleware\PersianNumberMiddleware;
use App\Models\Cart;
use App\Models\User;
use App\ThirdParty\Sms\MeliPayamak;
use App\ThirdParty\Sms\Patterns;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{

    public function __construct()
    {
        $this->middleware(PersianNumberMiddleware::class, ['only' => ['login', 'otp']]);
    }



    public function loginForm()
    {

        $message = '';
        if(isset($_COOKIE['gotoAfterLogin'])){
            $message = "برای ادامه لطفا وارد حساب کاربری خود شوید";
        }

        return view('login', ['message' => $message]);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile' => 'required',
        ],[
            'mobile.required' => 'لطفا شماره موبایل خود را وارد کنید',
        ]);

        if($validator->fails()){
            return back()->withErrors($validator);
        }

        $user = User::where('mobile', $request->mobile)->first();
        if(! $user){
            $user = User::create([
                'name' => '',
                'mobile' => $request->mobile,
                'password' => Hash::make('123456'),
            ]);
        }

        $otp = app()->environment() != 'local' ? rand(11111, 99999) : 11111;


        cache()->set("otp{$request->mobile}", $otp, 300 );

        $pattern = Patterns::login($otp);

        if(app()->environment() != 'local')
            (new MeliPayamak())->send($request->mobile, $pattern);

        if(isset($request->resend)){
            return response()->json(['class' => 'success', 'msg' => 'کد یکبار مصرف جدید برای شما پیامک شد'], 200);
        }
        else{
            return view('otp', ['mobile' => $request->mobile]);
        }
    }



    public function otp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'otp' => 'required',
        ],[
            'otp.required' => 'کد پیامک شده به شماره موبایل خود را وارد کنید',
        ]);

        if($validator->fails()){
            return response()->json(['class' => 'danger', 'msg' => $validator->errors()->first()], 422);
        }

        $user = User::where('mobile', $request->mobile)->first();
        if(! $user){
            return response()->json(['class' => 'danger', 'msg' => 'خطایی در پردازش اطلاعات رخ داد، لطفا دوباره تلاش کنید'], 400);
        }

        $sentOtp = cache()->get("otp{$request->mobile}");
        if(! $sentOtp)
            return response()->json(['class' => 'danger', 'msg' => 'زمان استفاده از کد یکبار مصرف به پایان رسیده است'], 400);

        if($sentOtp != $request->otp)
            return response()->json(['class' => 'danger', 'msg' => 'کد وارد شده صحیح نمی باشد'], 400);

        Auth::guard('customer')->login($user);

        $activeCart = Cart::getActive();

        $sessionId = $_COOKIE[config('setting.cookie_name')];
        if($sessionId && ! $activeCart){
            Cart::where('session_id', $sessionId)->update([
                'user_id' => auth()->guard('customer')->id()
            ]);
        }
        elseif($activeCart){
            $cart = Cart::with('items')->where('session_id', $sessionId)->first();
            if($cart){
                foreach($cart->items as $item){
                    $item->update([
                        'cart_id' => $activeCart->id,
                    ]);
                }
                $activeCart->load('items');
                $activeCart->update([
                    'amount' => $activeCart->items()->sum('amount'),
                    'discount' => $activeCart->items()->sum('discount'),
                ]);
                if($activeCart->id != $cart->id)
                    $cart->delete();
            }
        }

        $goto = '/client';
        if(isset($_COOKIE['gotoAfterLogin'])){
            $goto = $_COOKIE['gotoAfterLogin'];
            unset($_COOKIE['gotoAfterLogin']);
        }

        if(is_null($user->mobile_verified_at))
            $user->update(['mobile_verified_at' => Carbon::now()]);



        return response()->json(['class' => 'success', 'msg' => 'ورود به حساب کاربری موفقیت آمیز بود', 'goto' => $goto]);

    }

    public function logout()
    {
        Auth::logout();
        return redirect(url()->previous());
    }
}
