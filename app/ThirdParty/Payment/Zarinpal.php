<?php

namespace App\ThirdParty\Payment;

use Illuminate\Support\Facades\Http;

class Zarinpal extends AbstractPaymentGateway
{
    /**
     * @var \Illuminate\Config\Repository|\Illuminate\Contracts\Foundation\Application|mixed
     */
    private mixed $merchant;
    /**
     * @var \Illuminate\Config\Repository|\Illuminate\Contracts\Foundation\Application|mixed
     */
    private mixed $requestAddress;
    /**
     * @var \Illuminate\Config\Repository|\Illuminate\Contracts\Foundation\Application|mixed
     */
    private mixed $verifyAddress;
    /**
     * @var \Illuminate\Config\Repository|\Illuminate\Contracts\Foundation\Application|mixed
     */
    private mixed $startPay;



    public function __construct()
    {
        $this->merchant = config('payment.zarinpal.merchant');
        $this->requestAddress = config('payment.zarinpal.request_address');
        $this->verifyAddress = config('payment.zarinpal.verify_address');
        $this->startPay = config('payment.zarinpal.start_pay');
    }



    public function request(int $amount, string $gateway, string $hashedId) :string
    {
        $data = [
            "merchant_id"  => $this->merchant,
            "amount"       => $this->getAmount($amount),
            "callback_url" => route('callback', ['gateway' => $gateway, 'id' => $hashedId]),
            "description"  => "خرید محصول و خدمات",
            "metadata"     => ["mobile" => auth()->user()->mobile],
        ];

        $jsonData = json_encode($data);

        $response = Http::acceptJson()->withHeaders([
                           'Content-Type: application/json',
                           'Content-Length: ' . strlen($jsonData)
                       ])->post($this->requestAddress, $data)->json();

        if (empty($response['errors'])) {
            if ($response['data']['code'] == 100) {
                return  "{$this->startPay}/{$response['data']['authority']}";
            }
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
