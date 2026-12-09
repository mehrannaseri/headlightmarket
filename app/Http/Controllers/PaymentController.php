<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Libraries\Shipping;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\PaymentGateway;
use App\Models\ProductVariant;
use App\Models\Product;
use App\Models\Province;
use App\Models\Transaction;
use App\Models\User;
use App\ThirdParty\Payment\AbstractPaymentGateway;
use App\ThirdParty\Payment\Payer;
use App\ThirdParty\Sms\Patterns;
use App\ThirdParty\Sms\SmsSender;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Exception;

class PaymentController extends Controller
{
    private Payer     $payer;
    private SmsSender $smsSender;



    public function __construct(Payer $payer, SmsSender $smsSender)
    {
        $this->payer = $payer;
        $this->smsSender = $smsSender;
    }



    public function index()
    {
        $cart = Cart::getActive();
        $cartErrors = $cart ? $cart->checkoutErrors() : ['نشست سبد خرید شما منقضی شده یا سبد خرید در دسترس نیست؛ لطفاً دوباره محصولات را به سبد خرید اضافه کنید'];
        if ($cartErrors) {
            return redirect('/cart')->withErrors($cartErrors);
        }
        $cart->refreshPrices();
        //$cart = auth()->guard('customer')->user()->active_cart()->first();
        $provinces = Province::all();
        $user = null;
        //$user = auth()->guard('customer')->user();
        //$user->load('addresses');
        $shipping = Shipping::cost($cart);

        $gateways = PaymentGateway::active()->get();
        $torobpay = $gateways->contains('name', 'torobpay') ? (new \App\ThirdParty\Payment\TorobPay())->eligible($cart->amount + $shipping) : null;
        // TorobPay is only offered when it approves this amount
        $gateways = $gateways->reject(function($gateway) use ($torobpay){ return $gateway->name == 'torobpay' && ! $torobpay; })->values();
        return view('payment', compact('cart', 'provinces', 'user', 'shipping', 'torobpay', 'gateways'));
    }



    public function request(Request $request)
    {
        $cart = Cart::getActive();
        $cartErrors = $cart ? $cart->checkoutErrors() : ['نشست سبد خرید شما منقضی شده یا سبد خرید در دسترس نیست؛ لطفاً دوباره محصولات را به سبد خرید اضافه کنید'];
        if ($cartErrors) {
            return redirect('/cart')->withErrors($cartErrors)->withInput();
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'mobile' => 'required|numeric',
            'detail' => 'required',
            'zip_code' => 'required|numeric|digits:10',
            'city' => 'required|exists:cities,id',
            'description' => 'nullable',
            'gateway' => ['required', Rule::in(PaymentGateway::activeNames())]
        ],[
            'name.required' => 'نام و نام خانوادگی را وارد کنید',
            'mobile.required' => 'شماره همراه خود را وارد کنید',
            'mobile.numeric' => 'شماره همراه را درست وارد کنید',
            'address.required' => 'لطفا آدرس خود را انتخاب کنید',
            'gateway.required' => 'یکی از درگاه های پرداخت را انتخاب کنید',
            'gateway.in' => 'یکی از درگاه های پرداخت را انتخاب کنید',
            'detail.required' => 'آدرس خود را وارد کنید',
            'zip_code.required' => 'کد پستی معتبر وارد کنید',
            'zip_code.numeric' => 'فقط مجاز به وارد کردن عدد هستید',
            'zip_code.digits' => 'طول کد پستی نامعتبر است',
            'city.required' => 'لطفا شهر را انتخاب کنید',
            'city.exists' => 'شهر انتخاب شده در محدوده نمی باشد',
        ]);
        if($validator->fails()){
            return back()->withErrors($validator);
        }

        DB::beginTransaction();
        try{

            $user = User::where('mobile', $request->mobile)->first();
            if(! $user){
                $user = User::create([
                    'name' => $request->name,
                    'mobile' => $request->mobile,
                    'password' => Hash::make('123456'),
                ]);
            }

            Auth::guard('customer')->login($user);

            $address = Address::where('zip_code', $request->zip_code)->where('user_id', $user->id)->first();
            if(! $address){
                $address = Address::create([
                    'user_id' => $user->id,
                    'zip_code' => $request->zip_code,
                    'city_id' => $request->city,
                    'detail' => $request->detail
                ]);
            }
            elseif($address->city_id != $request->city || strcasecmp($address->detail, $request->detail) != 0){
                $address->update([
                    'city_id' => $request->city,
                    'detail' => $request->detail
                ]);
            }

            $cart->update([
                'user_id' => $user->id,
            ]);


            $order = Order::where('status', OrderStatus::AWAIT_PAYMENT)
                ->where('cart_id', $cart->id)->withCheckUser()->lockForUpdate()->first();

            if ($order && isset($order->notes['torobpay'])) {
                $stored = $order->notes['torobpay'];
                if (empty($stored['token']) || (int)($stored['amount'] ?? 0) !== (int)$order->payable) {
                    throw new \RuntimeException('اطلاعات پرداخت قبلی معتبر نیست؛ با پشتیبانی تماس بگیرید.');
                }
                $stored += ['transactionId' => (string)$order->factor_code];
                $torobpay = new \App\ThirdParty\Payment\TorobPay();
                $status = $torobpay->status($stored, $order->payable);
                if ($status['status'] !== 'REVERT' && isset($stored['cartFingerprint']) &&
                    $stored['cartFingerprint'] !== \App\ThirdParty\Payment\TorobPay::cartFingerprint($cart)) {
                    throw new \RuntimeException('سبد خرید پس از شروع پرداخت تغییر کرده است؛ برای تعیین تکلیف پرداخت قبلی با پشتیبانی تماس بگیرید.');
                }
                $resumeUrl = $torobpay->resumeUrl($stored, $status);
                if ($resumeUrl && $request->gateway === 'torobpay') {
                    DB::commit();
                    return redirect()->away($resumeUrl);
                }
                if ($status['status'] !== 'REVERT') {
                    // PENDING also includes paid orders waiting for verify. Never create
                    // another payment until the provider confirms the old one failed.
                    $reference = $torobpay->verify($stored, $order->payable);
                    $this->completePayment($order, 'torobpay', $reference);
                    DB::commit();
                    return redirect()->to('payment/success/'.$order->factor_code);
                }
                $previousNotes = $order->notes;
                unset($previousNotes['torobpay']);
                $order->update(['notes' => $previousNotes]);

            }
            $cart->refreshPrices();
            $shipping = Shipping::cost($cart);
            $baseAmount = (int)($cart->amount + $shipping);
            $gatewayFee = 0;
            $notes = [
                'gateway_fee' => $gatewayFee,
            ];
            if ($request->description) $notes['description'] = $request->description;
            if(! $order){
                $factor = Order::createFactorNum();
                $order = Order::create([
                    'cart_id' => $cart->id,
                    'address_id' => $address->id,
                    'factor_code' => $factor,
                    'amount' => $cart->amount + $cart->discount,
                    'discount' => $cart->discount,
                    'shipping' => $shipping,
                    'payable' => $baseAmount + $gatewayFee,
                    'gateway' => $request->gateway,
                    'status' => OrderStatus::AWAIT_PAYMENT,
                    'customer' => ['mobile' => $request->mobile, 'name' => $request->name],
                    'notes' => $notes,
                ]);
            }
            else{
                $order->update([
                    'address_id' => $address->id,
                    'amount' => $cart->amount + $cart->discount,
                    'discount' => $cart->discount,
                    'shipping' => $shipping,
                    'payable' => $baseAmount + $gatewayFee,
                    'gateway' => $request->gateway,
                    'status' => OrderStatus::AWAIT_PAYMENT,
                    'customer' => ['mobile' => $request->mobile, 'name' => $request->name],
                    'notes' => $notes,
                ]);
            }


            $gateway = $this->payer->generate($request->gateway);

            $gatewayAddress = $gateway->request($order->payable, $request->gateway, $order->factor_code);
            DB::commit();

            return redirect($gatewayAddress);
        }
        catch (Exception $exception){
            DB::rollBack();
            return back()->withErrors([$exception->getMessage()])->withInput();
        }


    }



    public function verify($gateway, $factorCode, Request $request)
    {
        DB::beginTransaction();
        $order = Order::where('gateway', $gateway)->lockForUpdate()->where('factor_code', $factorCode)
                      ->where('status', OrderStatus::AWAIT_PAYMENT)->first();

        if(! $order){
            DB::rollBack();
            session()->flash('notFound', 'سفارش یافت نشد');
            return view('factor');
        }


        try{
            $paymentGateway = $this->payer->generate($gateway);

            $token = $this->payer->getToken($gateway);

            if ($gateway === 'torobpay') {
                $stored = $order->notes['torobpay'] ?? [];
                if (empty($stored['token']) || (int)($stored['amount'] ?? 0) !== (int)$order->payable ||
                    (string)$request->input('transactionId') !== (string)($stored['transactionId'] ?? $factorCode)) {
                    throw new \RuntimeException('اطلاعات بازگشت ترب‌پی معتبر نیست.');
                }
                $tokenData = $stored + ['transactionId' => (string)$factorCode];
            } elseif ($gateway == 'bitpay') {
                $tokenData = [
                    'id_get'   => $request->id_get,
                    'trans_id' => $request->trans_id, // پارامتر سوم یا هر داده دیگری
                ];
            } else {
                $tokenData = $token;
            }

            $payResult = $paymentGateway->verify($tokenData, $order->payable);

            $this->completePayment($order, $gateway, $payResult);

            DB::commit();

            return redirect()->to('payment/success/'.$factorCode);

        }
        catch (\Exception $exception){
            DB::rollBack();
            session()->flash('error', $exception->getMessage());
            return view('factor');
        }

    }



    private function completePayment(Order $order, $gateway, $payResult)
    {
        $factorCode = $order->factor_code;
            $order->update([
                'status' => OrderStatus::PENDING,
            ]);

            $order->cart->update(['status' => 0]);
            foreach ($order->cart->items as $item){
                if(! is_null($item->variant_id)){
                    ProductVariant::withTrashed()->where('id', $item->variant_id)->decrement('quantity', $item->quantity);
                }
                $product = Product::find($item->product_id);
                $product->decrement('quantity', $item->quantity);
            }

            Transaction::updateOrCreate(
                ['order_id' => $order->id],
                [
                'user_id' => $order->cart->user_id,
                'order_id' => $order->id,
                'amount' => $order->payable,
                'gateway' => $gateway,
                'reference_code' => $payResult,
            ]);


            $amount = number_format($order->payable)." تومان";
            $pattern = Patterns::order(OrderStatus::PENDING, $factorCode, $amount);
            $mobile = $order->cart->owner->mobile == $order->customer['mobile'] ? $order->cart->owner->mobile : $order->customer['mobile'];

            if(app()->environment() != 'local')
                try { $this->smsSender->send($mobile, $pattern); } catch (\Exception $e) { report($e); }

    }

    public function successPay($id)
    {
        unset($_COOKIE[config('setting.cookie_name')]);
        $order = Order::with(['cart.items.product', 'cart.items.variant.values'])->where('factor_code', $id)
                      ->where('status', OrderStatus::PENDING)->withCheckUser()->first();

        return view('factor', ['factor' => $order]);
    }
}
