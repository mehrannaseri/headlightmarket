<?php

namespace App\ThirdParty\Sms;

use App\Enums\OrderStatus;

class Patterns
{
    public static function login($otp)
    {
        return [
            "text" => "{$otp};",
            "bodyId" => 225488
        ];
    }



    public static function order($status, $orderCode, $amount = null, $reason = null)
    {
        $pattern = null;
        //dd($status, OrderStatus::ACCEPTED);
        if($status === OrderStatus::ACCEPTED){
            $pattern = [
                "text" => "{$orderCode};",
                "bodyId" => 225492
            ];
        }
        elseif($status === OrderStatus::SHIPPING){
            $pattern = [
                "text" => "{$orderCode};{$reason};",
                "bodyId" => 535845
            ];
        }
        elseif($status === OrderStatus::CANCELED){
            $pattern = [
                "text" => "{$orderCode};{$reason};",
                "bodyId" => 535847
            ];
        }
        elseif($status === OrderStatus::PENDING){
            $pattern = [
                "text" => "{$orderCode};{$amount};",
                "bodyId" => 225441
            ];
        }

        return $pattern;
    }

    public static function satisfaction($name, $discount, $slug)
    {
        return [
            "text" => "{$name};{$discount};{$slug}",
            "bodyId" => 212228
        ];
    }
}
