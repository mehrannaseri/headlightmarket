<?php

namespace App\Http\Controllers\panel;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Libraries\Encryptor;
use App\Models\Order;
use App\ThirdParty\Sms\Patterns;
use App\ThirdParty\Sms\SmsSender;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class OrderController extends Controller
{
    private SmsSender $smsSender;



    /**
     * @param SmsSender $smsSender
     */
    public function __construct(SmsSender $smsSender)
    {

        $this->smsSender = $smsSender;
    }



    public function index()
    {
        $filterStatus = OrderStatus::followUpStatuses()[request('status', '')] ?? null;
        $orders = Order::with('cart.owner')
            ->when($filterStatus, function ($query) use ($filterStatus) {
                $query->where('status', $filterStatus->value);
            })->orderByDesc('id')->orderBy('status')->paginate(20)->withQueryString();
        return view('panel.order.index', compact('orders', 'filterStatus'));
    }



    public function show($id)
    {
        $order = Order::with( 'cart.items.satisfaction', 'cart.items.product', 'cart.items.variant.values', 'transaction', 'address.city.province')->orderBy('status')->find($id);
        $slug = (new Encryptor(substr($order->cart->owner->mobile, 2).$order->id))->encrypt();

        return view('panel.order.detail', compact('order', 'slug'));
    }



    public function update($id, $status)
    {
        $statuses = OrderStatus::getValues();

        $status = array_values(Arr::where($statuses, function ($value, $key) use ($status) {
            return $value->name == $status;
        }));

        $status = $status[0];

        $order = Order::with('cart.owner', 'address.city.province')->find($id);

        $reason = isset(request()->reason) ? request()->reason : null;

        $pattern = Patterns::order($status, $order->factor_code, $order->payable, $reason);

        if(app()->environment() != 'local' && $pattern != null){
            $mobile = $order->cart->owner->mobile == $order->customer['mobile'] ? $order->cart->owner->mobile : $order->customer['mobile'];

            $this->smsSender->send($mobile, $pattern);
        }



        $update['status'] = $status;

        if($status == OrderStatus::SHIPPING){
            $update['tracking'] = $reason;
        }
        if($status == OrderStatus::CANCELED){
            $update['notes'] = ['cancelReason' => $reason];
        }

        $order->update($update);

        return back();
    }



    public function satisfaction($id)
    {
        $order = Order::with('cart.owner', 'address.city.province')->find($id);
        $mobile = $order->cart->owner->mobile;

        $slug = (new Encryptor(substr($mobile, 2).$order->id))->encrypt();

        $name = $order->cart->owner->name ?? $order->customer['name'];
        $discount = 5;
        $pattern = Patterns::satisfaction($name, $discount, $slug);

        if(app()->environment() != 'local')
            $this->smsSender->send($order->cart->owner->mobile == $order->customer['mobile'] ? $order->cart->owner->mobile : $order->customer['mobile'], $pattern);

        $notes = $order->notes;

        $notes['satisfaction'] = 'نظرسنجی ارسال شد';

        $order->update(['notes' => $notes]);

        return back();
    }



    public function readyForPrint()
    {
        $orders = Order::with('cart.owner', 'address.city.province')->where('status', OrderStatus::ACCEPTED)->get();

        return response()->json(['data' => $orders]);
    }
}
