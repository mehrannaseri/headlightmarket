<?php

namespace App\ThirdParty\Sms;

use Exception;
use Melipayamak\MelipayamakApi;

class MeliPayamak implements SmsSender
{

    public function send($to, $pattern)
    {
        try{
            $username = '09180813451';
            $password = '0c949f18-df99-40cf-855d-5668f900adcc';

            $data = array_merge(array('username' => $username, 'password' => $password,'to' => $to), $pattern);
            $post_data = http_build_query($data);
            $handle = curl_init('https://rest.payamak-panel.com/api/SendSMS/BaseServiceNumber');
            curl_setopt($handle, CURLOPT_HTTPHEADER, array(
                'content-type' => 'application/x-www-form-urlencoded'
            ));
            curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($handle, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($handle, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($handle, CURLOPT_POST, true);
            curl_setopt($handle, CURLOPT_POSTFIELDS, $post_data);
            $response = curl_exec($handle);
        }catch(Exception $e){
            echo $e->getMessage();
        }
    }
}
