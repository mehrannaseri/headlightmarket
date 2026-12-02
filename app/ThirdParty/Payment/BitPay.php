<?php

namespace App\ThirdParty\Payment;

use Illuminate\Support\Facades\Http;

class BitPay extends AbstractPaymentGateway
{
    public function __construct()
    {
        $this->api_key = config('payment.bitpay.api_key');
        $this->address = config('payment.bitpay.address');
        $this->requestAddress = config('payment.bitpay.request_address');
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
             return  "{$this->address}-{$response}-get";
        } else {
            throw new \Exception('خطایی هنگام ارتباط با درگاه پرداخت رخ داد. لطفا دوباره تلاش کنید ', 400);
        }

    }



    public function verify($token, $amount)
    {
        $response = Http::asForm()->post($this->verifyAddress, [
            'api'      => $this->api_key,
            'id_get'   => $token['id_get'],
            'trans_id' => $token['trans_id'],
            'json'     => 1,
        ])->json();

        if (is_array($response)) {
            if($response['status'] == 1) {
                return $token['trans_id']."-".$token['id_get'];
            }
            elseif($response['status'] == 11){
                throw new \Exception('این تراکنش قبلا انجام شده است', 400);
            }
            elseif($response['status'] == -4) {
                throw new \Exception('پرداخت توسط شما لغو شد یا خطایی در پرداخت رخ داد.', 400);
            }
            else {
                throw new \Exception('عملیات پرداخت با خطا مواجه شد. در صورت کسر وجه از حساب شما، بعد از گذشت 72 ساعت توسط شبکه بانکی به حساب شما برگشت داده می شود', 400);
            }

        } else {
            throw new \Exception('عملیات پرداخت با خطا مواجه شد. در صورت کسر وجه از حساب شما، بعد از گذشت 72 ساعت توسط شبکه بانکی به حساب شما برگشت داده می شود', 400);
        }
    }
}
