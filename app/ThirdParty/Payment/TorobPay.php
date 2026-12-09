<?php

namespace App\ThirdParty\Payment;

use App\Models\Order;
use App\Models\PaymentGateway;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class TorobPay extends AbstractPaymentGateway
{
    private $accessToken;

    private function call($path, array $data, $method = 'post')
    {
        if (!$this->accessToken) {
            foreach (['client_id', 'client_secret', 'username', 'password'] as $key) {
                if (!config('payment.torobpay.'.$key)) {
                    throw new RuntimeException('تنظیمات درگاه ترب‌پی کامل نیست.');
                }
            }
            $auth = Http::timeout(20)->withBasicAuth(config('payment.torobpay.client_id'), config('payment.torobpay.client_secret'))
                ->post('https://cpg.torobpay.com/api/online/v1/oauth/token', [
                    'username' => config('payment.torobpay.username'), 'password' => config('payment.torobpay.password'),
                ]);
            if (!$auth->successful() || !is_string($auth->json('access_token'))) {
                $this->fail('oauth', $auth);
            }
            $this->accessToken = $auth->json('access_token');
        }
        $result = Http::timeout(20)->withToken($this->accessToken)->$method('https://cpg.torobpay.com/api/online/'.$path, $data);
        if (!$result->successful() || $result->json('successful') !== true || !is_array($result->json('response'))) {
            $this->fail(basename($path), $result);
        }
        return $result->json('response');
    }

    private function responseShape($value, $depth = 0)
    {
        if (!is_array($value) || $depth >= 3) return gettype($value);
        $shape = [];
        foreach (array_slice($value, 0, 20, true) as $key => $child) {
            // Record only conventional field names; arbitrary keys can contain personal data.
            $safeKey = preg_match('/^[a-zA-Z_]{1,40}$/', (string)$key) ? $key : '[key]';
            $shape[$safeKey] = $this->responseShape($child, $depth + 1);
        }
        return $shape;
    }

    private function knownError($body)
    {
        $text = strtolower(json_encode($body) ?: '');
        foreach (['invalid order state', 'invalid token', 'not matching token and order', 'no order', 'merchant inactive', 'invalid input'] as $phrase) {
            if (strpos($text, $phrase) !== false) return $phrase;
        }
        return null;
    }

    private function fail($operation, $response)
    {
        $rawCode = $response->json('errorData.errorCode') ?? $response->json('error.code') ?? $response->json('code');
        $code = is_numeric($rawCode) ? (int)$rawCode : 0;
        $displayCode = $code ?: 'نامشخص';
        if (is_string($rawCode) && preg_match('/^[A-Z][A-Z0-9_]{0,63}$/i', $rawCode)) {
            $displayCode = $rawCode;
        }
        // Never log credentials, customer data, tokens or the raw response body.
        \Illuminate\Support\Facades\Log::warning('TorobPay request rejected', [
            'operation' => $operation, 'http_status' => $response->status(), 'error_code' => $displayCode,
            'response_shape' => $this->responseShape($response->json()),
            'body_type' => is_array($response->json()) ? 'json' : 'non-json',
            'known_error' => $this->knownError($response->json()),
        ]);
        $messages = [
            1000 => 'احراز هویت یا اطلاعات درخواست ترب‌پی معتبر نیست.',
            1003 => 'اطلاعات سفارش ارسالی به ترب‌پی معتبر نیست.',
            1005 => 'توکن پرداخت ترب‌پی معتبر نیست.',
            1007 => 'تراکنش قبلی در ترب‌پی یافت نشد؛ برای بررسی با پشتیبانی تماس بگیرید.',
            1048 => 'تراکنش ترب‌پی با اطلاعات پذیرنده مطابقت ندارد.',
            1053 => $operation === 'verify'
                ? 'پرداخت قبلی هنوز قابل تأیید نیست؛ اگر پرداخت را رها کرده‌اید، تا تعیین وضعیت آن چند دقیقه صبر کنید و دوباره تلاش کنید.'
                : 'وضعیت فعلی تراکنش ترب‌پی اجازه انجام این مرحله را نمی‌دهد.',
            1099 => 'پذیرندگی ترب‌پی غیرفعال است.',
        ];
        $stages = ['oauth' => 'ورود', 'eligible' => 'بررسی صلاحیت', 'token' => 'ایجاد پرداخت', 'status' => 'استعلام', 'verify' => 'تأیید', 'settle' => 'تسویه'];
        $message = $messages[$code] ?? 'درخواست ترب‌پی انجام نشد؛ دوباره تلاش کنید.';
        if ($code === 0 && $this->knownError($response->json()) === 'invalid order state') {
            $message = $messages[1053];
        }
        throw new RuntimeException($message.' (مرحله: '.($stages[$operation] ?? 'پرداخت').
            '، کد: '.$displayCode.'، HTTP: '.$response->status().')');
    }

    public function eligible($amount)
    {
        if (!PaymentGateway::isActive('torobpay')) return null;
        try {
            $response = $this->call('offer/v1/eligible', ['amount' => $this->getAmount($amount)], 'get');
            return ($response['eligible'] ?? false) === true ? $response : null;
        } catch (\Exception $e) {
            return null;
        }
    }

    public function request(int $amount, string $gateway, string $hashedId): string
    {
        if (!$this->eligible($amount)) throw new RuntimeException('پرداخت اقساطی ترب‌پی برای این سفارش در دسترس نیست.');
        $order = Order::with('cart.items.product.categories', 'address.city.province')->where('factor_code', $hashedId)->firstOrFail();
        $items = [];
        foreach ($order->cart->items as $item) {
            $items[] = [
                'id' => (string)$item->id, 'name' => $item->product->name,
                'count' => (int)$item->quantity,
                'amount' => $this->getAmount(($item->amount + $item->discount) / $item->quantity),
                'category' => optional($item->product->categories->first())->name ?? 'کالا', 'commissionType' => 0,
            ];
        }
        $fee = (int)($order->notes['gateway_fee'] ?? 0);
        if ($fee > 0) {
            $items[] = [
                'id' => 'torobpay-fee', 'name' => 'کارمزد درگاه ترب‌پی',
                'count' => 1, 'amount' => $this->getAmount($fee),
                'category' => 'کارمزد پرداخت', 'commissionType' => 0,
            ];
        }
        $transactionId = (string) \Illuminate\Support\Str::uuid();
        $response = $this->call('payment/v1/token', [
            'amount' => $this->getAmount($amount), 'discountAmount' => $this->getAmount($order->discount),
            'paymentMethodTypeDto' => 'ONLINE_CREDIT', 'transactionId' => $transactionId,
            'returnURL' => route('callback', ['gateway' => 'torobpay', 'id' => $hashedId]),
            'mobile' => $order->customer['mobile'], 'registration_phone_number' => $order->customer['mobile'],
            'customer_full_name' => $order->customer['name'], 'address' => $order->address->detail,
            'postalCode' => $order->address->zip_code, 'city' => $order->address->city->title,
            'province' => $order->address->city->province->title,
            'cartList' => [[
                'cartId' => (string)$order->cart_id, 'totalAmount' => $this->getAmount($order->amount + $order->shipping + $fee),
                'shippingAmount' => $this->getAmount($order->shipping), 'taxAmount' => 0,
                'isShipmentIncluded' => true, 'isTaxIncluded' => true, 'cartItems' => $items,
            ]],
        ]);
        if (empty($response['paymentToken']) || !filter_var($response['paymentPageUrl'] ?? '', FILTER_VALIDATE_URL) || parse_url($response['paymentPageUrl'], PHP_URL_SCHEME) !== 'https') {
            throw new RuntimeException('پاسخ درگاه ترب‌پی معتبر نیست.');
        }
        $notes = $order->notes ?? [];
        $notes['torobpay'] = ['token' => $response['paymentToken'], 'amount' => $amount, 'transactionId' => $transactionId,
            'paymentPageUrl' => $response['paymentPageUrl'],
            'cartFingerprint' => self::cartFingerprint($order->cart),
        ];
        $order->update(['notes' => $notes]);
        return $response['paymentPageUrl'];
    }

    public static function cartFingerprint($cart): string
    {
        return hash('sha256', json_encode($cart->items->sortBy('id')->map(function ($item) {
            return [(int)$item->id, (int)$item->product_id, (int)$item->variant_id,
                (int)$item->quantity, (int)$item->amount, (int)$item->discount];
        })->values()->all()));
    }

    public function resumeUrl(array $stored, array $status): ?string
    {
        $url = $stored['paymentPageUrl'] ?? null;
        if (($status['status'] ?? '') !== 'PENDING' || !is_string($url) ||
            !filter_var($url, FILTER_VALIDATE_URL) || parse_url($url, PHP_URL_SCHEME) !== 'https') {
            return null;
        }
        return $url;
    }

    public function status($token, $amount)
    {
        $status = $this->call('payment/v1/status', ['paymentToken' => $token['token']], 'get');
        if ((string)($status['transactionId'] ?? '') !== (string)$token['transactionId'] ||
            (int)($status['amount'] ?? 0) !== $this->getAmount($amount)) {
            throw new RuntimeException('اطلاعات پرداخت ترب‌پی با سفارش مطابقت ندارد.');
        }
        if (!in_array($status['status'] ?? '', ['PENDING', 'VERIFY', 'SETTLE', 'REVERT'], true)) {
            throw new RuntimeException('وضعیت پرداخت ترب‌پی مشخص نیست؛ کمی بعد دوباره تلاش کنید.');
        }
        return $status;
    }

    public function verify($token, $amount)
    {
        $status = $this->status($token, $amount);
        if (!in_array($status['status'] ?? '', ['PENDING', 'VERIFY', 'SETTLE'], true)) {
            throw new RuntimeException('پرداخت ترب‌پی موفق نبود.');
        }
        foreach (($status['status'] === 'PENDING' ? ['verify', 'settle'] : ($status['status'] === 'VERIFY' ? ['settle'] : [])) as $operation) {
            $response = $this->call('payment/v1/'.$operation, ['paymentToken' => $token['token']]);
            if ((string)($response['transactionId'] ?? '') !== (string)$token['transactionId']) {
                throw new RuntimeException('شناسه پرداخت ترب‌پی معتبر نیست.');
            }
        }
        return $status['transactionId'];
    }
}
