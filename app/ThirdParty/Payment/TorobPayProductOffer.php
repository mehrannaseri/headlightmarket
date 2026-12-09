<?php

namespace App\ThirdParty\Payment;

use App\Models\PaymentGateway;
use Illuminate\Support\Facades\Cache;

class TorobPayProductOffer
{
    public function estimate($productId, $variantId, int $price): ?array
    {
        if (!PaymentGateway::isActive('torobpay') || $price <= 0) return null;
        $fee = 0;
        $total = $price + $fee;
        $key = 'torobpay:product-offer:v3:'.hash('sha256', json_encode([
            $productId, $variantId, $price, config('payment.torobpay.client_id'),
        ]));
        $offer = Cache::get($key);
        if ($offer === null) {
            $offer = (new TorobPay())->eligible($total) ?: false;
            Cache::put($key, $offer, $offer ? max(1, (int)config('payment.torobpay.product_cache_seconds', 3600)) : 60);
        }
        if (!$offer) return null;
        // This endpoint returns eligibility, not an installment schedule.
        $installments = array_fill(0, 4, intdiv($total, 4));
        $installments[0] += $total % 4;
        return ['estimated' => true, 'installments' => $installments, 'total' => $total, 'cash_price' => $price,
            'fee' => $fee];
    }
}
