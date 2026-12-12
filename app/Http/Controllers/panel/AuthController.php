<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function index()
    {
        return view('panel.dashboard');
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
