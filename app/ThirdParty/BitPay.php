<?php

namespace App\ThirdParty\Payment;

use Illuminate\Support\Facades\Http;

class BitPay extends AbstractPaymentGateway
{
    public function __construct()
    {
        $this->api_key = config('payment.bitpay.api_key');
        $this->requestAddress = config('payment.bitpay.address');
        $this->verifyAddress = config('payment.bitpay.verify_address');
        $this->startPay = config('payment.zarinpal.start_pay');
    }



    public function request(int $amount, string $gateway, string $hashedId) :string
    {
        $response = Http::asForm()->post($this->requestAddress, [
            'api'         => $this->api_key,
            'amount'      => $this->getAmount($amount),
            'redirect'    => urlencode(route('callback', ['gateway' => $gateway, 'id' => $hashedId])),
//            'factorId'    => $factorId,
//            'name'        => $name,
//            'email'       => $email,
            'description' => "خرید محصول و خدمات",
        ])->json();

        if($response > 0){
             return  "{$this->verifyAddress}-{$response}-get";
        } else {
            throw new \Exception('خطایی هنگام ارتباط با درگاه پرداخت رخ داد. لطفا دوباره تلاش کنید ', 400);
        }

    }



    public function verify($token, $amount)
    {
        $data = [
            "merchant_id"  => $this->merchant,
            "amount"       => $this->getAmount($amount),
            'authority'    => $token
        ];

        $jsonData = json_encode($data);

        $response = Http::acceptJson()->withHeaders([
            'Content-Type: application/json',
            'Content-Length: ' . strlen($jsonData)
        ])->post($this->verifyAddress, $data)->json();

        if (empty($response['errors'])) {
            if ($response['data']['code'] == 100) {
                return $response['data']['ref_id'];
            }
        } else {
            if($response['errors']['code'] == -51){
                throw new \Exception('عملیات پرداخت توسط شما لغو شد.', 400);
            }
            throw new \Exception('عملیات پرداخت با خطا مواجه شد. در صورت کسر وجه از حساب شما، بعد از گذشت 72 ساعت توسط شبکه بانکی به حساب شما برگشت داده می شود', 400);
        }
    }
}
