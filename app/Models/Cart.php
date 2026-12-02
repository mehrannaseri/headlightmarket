<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cart extends Model
{
    use HasFactory;

    protected $guarded = ['id'];



    public function items()
    {
        return $this->hasMany(CartItem::class);
    }



    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function refreshPrices()
    {
        if ((int)$this->status !== 1) return;
        $pending = Order::where('cart_id', $this->id)->where('status', \App\Enums\OrderStatus::AWAIT_PAYMENT->value)->get();
        foreach ($pending as $order) {
            if (isset($order->notes['torobpay']['token'])) return;
        }
        \Illuminate\Support\Facades\DB::transaction(function () {
            foreach ($this->items as $item) {
                if (!$item->product) continue;
                $variant = $item->value_id ? $item->product->variable_prices->firstWhere('value_id', $item->value_id) : null;
                if ($item->value_id && !$variant) continue;
                [, $price, $discount] = $variant ? $item->product->getVariablePrice($variant) : $item->product->getPrice();
                if (!is_numeric($price) || $price <= 0) continue;
                $item->update(['unit_price' => $price, 'amount' => $price * $item->quantity,
                    'discount' => $discount * $item->quantity]);
            }
            $this->update(['amount' => $this->items()->sum('amount'), 'discount' => $this->items()->sum('discount')]);
        });
    }

    public function stockErrors()
    {
        // Reload stock so a cart loaded before an inventory change is checked again.
        $this->load('items.product.variable_prices', 'items.value');

        if ($this->items->isEmpty()) {
            return ['سبد خرید شما خالی است'];
        }

        $errors = [];
        foreach ($this->items as $item) {
            $product = $item->product;
            $name = $product ? $product->name : 'محصول حذف‌شده';
            $stock = $product ? (int) $product->quantity : 0;

            if (! is_null($item->value_id)) {
                $variant = $product ? $product->variable_prices->where('value_id', $item->value_id)->first() : null;
                $stock = min($stock, $variant ? (int) $variant->quantity : 0);
                $name .= $item->value ? ' - '.$item->value->value : ' - گزینه انتخاب‌شده';
            }

            if ($stock <= 0) {
                $errors[] = "محصول {$name} در حال حاضر موجود نیست؛ لطفاً آن را از سبد خرید حذف کنید";
            } elseif ($item->quantity > $stock) {
                $errors[] = "فقط {$stock} عدد از محصول {$name} موجود است؛ لطفاً تعداد را در سبد خرید اصلاح کنید";
            }
        }

        return $errors;
    }

    public function checkoutErrors()
    {
        $errors = $this->stockErrors();
        if ($errors) {
            return $errors;
        }

        if ($this->status != 1 || $this->amount <= 0 || $this->items->sum('amount') <= 0 ||
            $this->items->contains(function ($item) { return $item->quantity <= 0; })) {
            return ['سبد خرید شما برای پرداخت معتبر نیست؛ لطفاً سبد خرید را بررسی و دوباره اقدام کنید'];
        }

        return [];
    }



    public static function getActive()
    {
        $customerId = auth()->guard('customer')->id();
        $sessionId = $_COOKIE[config('setting.cookie_name')] ?? null;

        // A guest without a cart cookie must never fall back to another cart.
        if (! $customerId && (! is_string($sessionId) || trim($sessionId) === '')) {
            return null;
        }

        return self::with('items.product.file.data')->where('status', 1)
            ->when($customerId, function($query) use ($customerId){
                $query->where('user_id', $customerId);
            })->when(! $customerId, function($query) use ($sessionId){
                $query->where('session_id', $sessionId);
            })->first();
    }

}
