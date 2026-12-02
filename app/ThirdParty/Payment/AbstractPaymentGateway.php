<?php

namespace App\ThirdParty\Payment;

abstract class AbstractPaymentGateway
{

    protected function getAmount($amount) :int
    {
        return $amount * 10; //to rial
    }

    public function request(int $amount, string $gateway, string $hashedId) :string
    {

    }



    public function verify($token, $amount){

    }
}
