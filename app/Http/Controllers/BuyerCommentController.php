<?php

namespace App\Http\Controllers;

use App\Libraries\Encryptor;
use App\Libraries\Satisfaction;
use App\Models\BuyerComment;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class BuyerCommentController extends Controller
{
    public function index($slug)
    {
        $decryptedSlug = (new Encryptor($slug))->decrypt();

        $mobile = '09'.substr($decryptedSlug, 0, 9);
        $id = substr($decryptedSlug, 9);

        $order = Order::with('cart.items.product')->whereHas('cart', function($query) use ($mobile){
            $query->whereHas('owner', function($query) use ($mobile){
                $query->where('mobile', $mobile);
            });
        })->findOrfail($id);



        return view('satisfaction', compact('slug', 'order'));
    }



    public function store(Request $request, $slug)
    {
        $slug = (new Encryptor($slug))->decrypt();

        $mobile = '09'.substr($slug, 0, 9);
        $id = substr($slug, 9);


        $order = Order::with('cart.items.product')->whereHas('cart', function($query) use ($mobile){
            $query->whereHas('owner', function($query) use ($mobile){
                $query->where('mobile', $mobile);
            });
        })->findOrfail($id);

        foreach ($order->cart->items as $item) {
            BuyerComment::create([
                'order_id' => $id,
                'cart_item_id' => $item->id,
                'suggest_buying' => $request->buy_suggest[$item->id],
                'satisfaction_percentage' => $request->satisfaction_percentage[$item->id],
                'description' => $request->description[$item->id],
                'status' => 2
            ]);
        }

        User::where('mobile', $mobile)->update(['discount' => '5']);

        return response()->json([], 200);
    }
}
