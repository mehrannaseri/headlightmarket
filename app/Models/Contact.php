<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** The store's address, email, phone numbers and opening hours: a single row. */
class Contact extends Model
{
    protected $table = 'contact';

    public static function current()
    {
        return self::orderBy('id')->first();
    }
}
