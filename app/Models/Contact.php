<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    const SITES = [
        'moboplus' => 'موبوپلاس',
        'mobile51' => 'موبایل ۵۱',
    ];

    protected $table = 'contact';

    public static function forSite($site = 'moboplus')
    {
        return self::where('site', $site)->first();
    }
}
