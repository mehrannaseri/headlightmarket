<?php

namespace App\ThirdParty\Payment;


class AqayePardakht extends AbstractPaymentGateway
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
    private mixed $startPay;

    public function __construct()
    {
        $this->merchant = config('payment.aqayepardakht.merchant');
        $this->requestAddress = config('payment.aqayepardakht.request_address');
        $this->startPay = config('payment.aqayepardakht.start_pay');
    }

    public function request(int $amount, string $gateway, string $hashedId): string
    {
        $data = [
            'pin'    => $this->merchant,
            'amount'    => $amount,
            'callback' => route('callback', ['gateway' => $gateway, 'id' => $hashedId]),
            'mobile' => auth()->user()->mobile,
            'description' => "خرید محصول و خدمات"
        ];

        $data = json_encode($data);
        $ch = curl_init($this->requestAddress.'/create');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLINFO_HEADER_OUT, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
                'Content-Length: ' . strlen($data))
        );
        $result = curl_exec($ch);
        curl_close($ch);
        $result = json_decode($result);
        if ($result && $result->status == "success") {
            return $this->startPay.'/'.$result->transid;
        } else {
            throw new \Exception('خطایی هنگام ارتباط با درگاه پرداخت رخ داد. لطفا دوباره تلاش کنید ', 400);
        }
    }

    public function verify($token, $amount)
    {
        $data = [
            'pin'    => $this->merchant,
            'amount'    => $amount,
            'transid' => $token
        ];

        $data = json_encode($data);
        $ch = curl_init($this->requestAddress.'/verify');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLINFO_HEADER_OUT, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
                'Content-Length: ' . strlen($data))
        );
        $result = curl_exec($ch);
        curl_close($ch);
        $result = json_decode($result);
        if ($result->code == "1") {
            return request('tracking_number');
        } else {
            throw new \Exception('عملیات پرداخت با خطا مواجه شد. در صورت کسر وجه از حساب شما، بعد از گذشت 72 ساعت توسط شبکه بانکی به حساب شما برگشت داده می شود', 400);
        }
    }
}
