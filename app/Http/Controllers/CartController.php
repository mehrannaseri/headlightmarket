<?php

namespace App\Http\Controllers;

use App\Libraries\Cookie;
use App\Libraries\Shipping;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class CartController extends Controller
{


    public function index()
    {
        $sessionId = Cookie::set();
        $cart = Cart::with(['items' => function($query){
            $query->with('product.file.data', 'variant.values');
        }])->when(auth()->guard('customer')->check(), function($query){
            $query->where('user_id', auth()->guard('customer')->id());
        })->when(! auth()->guard('customer')->check(), function($query) use ($sessionId){
            $query->where('session_id', $sessionId);
        })->where('status', 1)->first();

        $category = Category::where('title', 'like', '%کالای دیجیتال%')->first();

        if($cart) {
            $cart->refreshPrices();
            $cart->shipping = $this->getShippingPrice($cart);
        }

        return view('cart', compact('cart', 'category'));
    }



    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => ['required'],
            'quantity' => ['required'],
            'attributeValue' => ['nullable']
        ]);
        if($validator->fails()) {
            return response()->json(['code'=> 0, 'msg' => $validator->errors()->first(), 'class' => 'danger']);
        }

        DB::beginTransaction();
        try{
            $product = Product::with('price', 'discount')->findOrFail(($request->id - 8)/15);


            $cart = $this->getCart();
            $cart->refreshPrices();

            $variant = null;
            if(! $product->isVariable()){
                if($request->quantity > $product->quantity){
                    throw new Exception('این تعداد کالا در انبار موجود نیست',400);
                }
                $priceData = $product->getPrice();
            }

            else{
                if(! $request->filled('variant')){
                    throw new Exception('لطفا گزینه های محصول را انتخاب کنید',400);
                }
                $variant = $product->variants->firstWhere('id', (int) $request->variant);
                if(! $variant){
                    throw new Exception('گزینه انتخاب شده برای این محصول وجود ندارد',400);
                }
                if($request->quantity > $variant->quantity){
                    throw new Exception('این تعداد کالا در انبار موجود نیست',400);
                }

                $priceData = $product->getVariantPrice($variant);
            }


            $price = $priceData[1];
            $discount = $priceData[2];

            $item = $cart->items()->where('product_id', $product->id)
                ->where('variant_id', optional($variant)->id)->first();
            if(! $item){
                $cart->items()->create([
                    'product_id' => $product->id,
                    'variant_id' => optional($variant)->id,
                    'quantity' => $request->quantity,
                    'unit_price' => $price,
                    'discount' => $discount * $request->quantity,
                    'amount' => $price * $request->quantity
                ]);
            }
            else{
                if($request->quantity == 0){
                    $item->delete();
                }
                else
                    $item->update([
                        'quantity' => $request->quantity + $item->quantity,
                        'unit_price' => $price,
                        'discount' => $discount * ($request->quantity + $item->quantity),
                        'amount' => $price * ($request->quantity + $item->quantity)
                    ]);
            }

            $cart->update([
                'amount' => $cart->items()->sum('amount'),
                'discount' => $cart->items()->sum('discount'),
            ]);

            $cart->load('items.product.file.data', 'items.variant.values');
            DB::commit();

            return $this->response($cart, 100, "محصول به سبد خرید اضافه شد");

        }
        catch (Exception $exception){
            DB::rollBack();
            return response()->json(['code' => 0, 'msg' => $exception->getMessage(), 'class' => 'danger'], 400);

        }
    }



    public function update(Request $request)
    {
        $cart = $this->getCart();

        $product = Product::with('price', 'discount')->findOrFail(($request->id - 8)/15);

        $item = $cart->items->where('product_id', $product->id)
            ->when($request->filled('item'), function ($items) use ($request){
                return $items->where('id', $request->item);
            })->first();

        $variant = $item && ! is_null($item->variant_id) ? $product->variants->firstWhere('id', $item->variant_id) : null;
        if($item && ! is_null($item->variant_id) && ! $variant){
            $cart->shipping = $this->getShippingPrice($cart);
            return $this->response($cart, 400, "این گزینه از محصول دیگر موجود نیست");
        }
        if($variant){
            $priceData = $product->getVariantPrice($variant);
            $stock = $variant->quantity;
        }
        else{
            $priceData = $product->getPrice();
            $stock = $product->quantity;
        }
        $price = $priceData[1];
        $discount = $priceData[2];

        if($request->quantity > $stock){
            $cart->shipping = $this->getShippingPrice($cart);
            return $this->response($cart, 400, "این تعداد کالا در انبار موجود نیست");
        }
        $item->update([
            'unit_price' => $price,
            'quantity' => $request->quantity,
            'discount' => $discount * $request->quantity,
            'amount' => $price * $request->quantity
        ]);

        $cart->update([
            'amount' => $cart->items()->sum('amount'),
            'discount' => $cart->items()->sum('discount'),
        ]);

        $cart->shipping = $this->getShippingPrice($cart);

        return $this->response($cart, 100, "سبد خرید شما به‌روز شد");

    }

    public function delete($id)
    {
        $cart = $this->getCart();

        $item = CartItem::where('cart_id', $cart->id)->findOrFail($id);

        $item->delete();

        $cart->update([
            'amount' => $cart->items()->sum('amount'),
            'discount' => $cart->items()->sum('discount'),
        ]);

        $cart->refresh();
        $cart->shipping = $this->getShippingPrice($cart);

        return $this->response($cart, 100, "محصول از سبد خرید حذف شد");

    }



    private function getCart()
    {
        $sessionId = $_COOKIE[config('setting.cookie_name')];
        if(auth()->guard('customer')->check()){
            $cart = optional(auth()->guard('customer')->user())->active_cart()->first();
        }
        else
            $cart = Cart::where('session_id', $sessionId)->where('status', 1)->first();


        if(! $cart)
            $cart = Cart::create([
                'user_id' => auth()->guard('customer')->id() ?? null,
                'session_id' => $sessionId,
            ]);

        $cart->load('items');

        return $cart;
    }



    private function response($cart, $code, $msg)
    {
        $productsInCartHtml = View::make('part.productsInCart', ['cart' => $cart])->render();
        return response()->json([
            'code' => $code,
            'msg' => $msg,
            'itemsHtml' => $productsInCartHtml,
            'data' => $cart->toArray(),
            'class' => $code == 100 ? 'success' : 'error'
        ]);
    }



    private function getShippingPrice($cart)
    {
        return Shipping::cost($cart);
    }

}
