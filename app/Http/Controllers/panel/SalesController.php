<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Sale;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;

class SalesController extends Controller
{
    public function index()
    {
        $month = Jalalian::now()->getFirstDayOfMonth()->format('Y-m-d');

        $sale = Sale::with('items')->where('month', $month)->first();


        return view('panel.sale.index', compact('sale'));
    }



    public function create()
    {
        return view('panel.sale.add');
    }



    public function store(Request $request)
    {
        $month = Jalalian::now()->getFirstDayOfMonth()->format('Y-m-d');

        $sale = Sale::with('items')->where('month', $month)->first();
        if(! $sale){
            $sale = Sale::create([
                'month' => $month,
            ]);
        }

        $sale->items()->create([
            'amount' => $request->amount,
            'description' => $request->description
        ]);

        $sale->increment('amount', $request->amount);

        $sale->refresh();

        $admins = Admin::where('status', 1)->where('portion', '>', 0)->get();

        $share_portion = [];
        foreach ($admins as $admin){
            $portion         = $sale->amount * $admin->portion;
            $share_portion[] = ['admin_id' => $admin->id, 'portion' => $portion];
        }

        $sale->update(['portion' => $share_portion]);

        return view('panel.sale.add')->with(['success' => 'اضافه شد']);
    }
}
