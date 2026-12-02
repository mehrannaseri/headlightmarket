<?php

namespace App\ThirdParty\Payment;

class Payer
{
    public function generate($gateway)
    {
        if ($gateway === 'torobpay') {
            return new TorobPay();
        }
        if($gateway === 'zarinpal'){
            return new Zarinpal();
        }
        elseif($gateway === 'aqayepardakht'){
            return new AqayePardakht();
        }
        elseif($gateway === 'bitpay'){
            return new BitPay();
        }
    }



    public function getToken($gateway)
    {
        if($gateway === 'zarinpal'){
            return request('Authority');
        }
        elseif($gateway === 'aqayepardakht'){
            return request('transid');
        }
        elseif($gateway === 'bitpay'){
            return request('trans_id');
        }
    }
}
