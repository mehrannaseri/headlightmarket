<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Social extends Model
{
    const CACHE_KEY = 'footer_socials';

    protected $guarded = [];

    /** Networks for the footer, cached until the panel changes them. */
    public static function visible()
    {
        return cache()->rememberForever(self::CACHE_KEY, function(){
            return self::orderBy('id')->get(['name', 'link', 'icon']);
        });
    }

    public static function forgetCache()
    {
        cache()->forget(self::CACHE_KEY);
    }
}
