<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $admins = Admin::paginate(10);

        return view('panel.user.index', ['admins' => $admins]);
    }

    public function create()
    {
        return view('panel.user.add');
    }

    public function store(Request $request)
    {
        $this->validate($request,[
            'name' => 'required',
            'mobile' => 'required',
            'password' => 'required',
        ]);

        $admin = Admin::getByMobile($request->mobile);
        if($admin)
            return back()->with(['danger' => 'این شماره موبایل از قبل ثبت شده است']);

        Admin::create([
            'name' => $request->name,
            'mobile' => $request->mobile,
            'password' => Hash::make($request->password)
        ]);

        return back()->with(['success' => 'اضافه شد']);
    }
}
