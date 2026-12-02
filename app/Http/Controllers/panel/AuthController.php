<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Morilog\Jalali\Jalalian;

class AuthController extends Controller
{
    public function index()
    {
        $user = auth()->guard('admin')->user();

        $month = Jalalian::now()->getFirstDayOfMonth()->format('Y-m-d');

        $readableMonth = Jalalian::now()->format('%B');

        $sale = Sale::where('month', $month)->first();

        if($sale){
            $myPortion = $sale->amount * $user->portion;
        }
        else
            $myPortion = 0;

        $admins = Admin::where('portion', '>', 0)->get();

        if($sale){
            $admins->map(function($admin) use ($sale){
                $portion = array_values(Arr::where(json_decode($sale->portion), function ($value, $key) use ($admin) {
                    return $value->admin_id == $admin->id;
                }));
                $admin->portion =  $portion ? $portion[0]->portion: 0;
            });
        }


        $sales = Sale::orderByDesc('id')->limit(12)->get()->reverse();

        $xValues= [];
        $month = Jalalian::now()->addMonths(1);
        for($i = count($sales); $i > 0; $i--){
            $xValues[] = $month->subMonths($i)->format('%B-y');
        }
        $data = [];
        $sales->each(function($sale) use (&$data){
            $portionArray = json_decode($sale->portion, true);
            $adminPortion = array_values(Arr::where($portionArray, function ($value, $key) {
                return $value['admin_id'] == auth()->guard('admin')->id();
            }));
            $data[] = $adminPortion[0]['portion'];
        });



        return view('panel.dashboard', [
            'chart' => [
                'xValues' => $xValues,
                'data' => $data
            ],
            'portion' => $myPortion,
            'month' => $readableMonth,
            'admins' => $admins
        ]);
    }
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile' => 'required',
            'password' => 'required'
        ]);
        if($validator->fails())
            throw new ValidationException($validator);

        $admin = Admin::getByMobile($request->mobile);
        if(! $admin)
            return back()->with('danger' , 'ورودی نامعتبر');
        if(! $admin->status)
            return back()->with('warning' , 'حساب بلاک شده است');
        if(! Hash::check($request->password, $admin->password))
            return back()->with('warning' , 'حساب کاربری یافت نشد');
        if(Auth::guard('admin')->attempt($request->only('mobile', 'password'))){
            return redirect()->to('panel/dashboard');
        }
        return back()->with('warning' , 'حساب کاربری یافت نشد');

    }
}
