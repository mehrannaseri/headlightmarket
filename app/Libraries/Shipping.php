<?php

namespace App\Libraries;

class Shipping
{
    public static function cost($cart)
    {
        return $cart ? (int) config('setting.shipping_cost') : 0;
    }
}
