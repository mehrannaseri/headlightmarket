<?php

namespace App\Libraries;

use Illuminate\Support\Facades\Cookie as Cook;

class Cookie
{
    public static function unique_code()
    {
        return "BANEHSARA:".substr(base_convert(sha1(uniqid(mt_rand())), 16, 36), 0, 9);
    }



    public static function set()
    {
        $sessionCode = self::unique_code();
        if(! isset($_COOKIE[config('setting.cookie_name')])){
            setcookie(config('setting.cookie_name'), $sessionCode, time() + (86400 * 20), "/");
            return $sessionCode;
        }
        else{
            return $_COOKIE[config('setting.cookie_name')];
        }


    }
}
