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

    /**
     * Sender of the shipping labels printed from the orders pages (public/dist/js/printer.js):
     * the address managed in the panel, and its sender phone or else the first of the store's numbers.
     */
    public static function shippingSender()
    {
        $contact = self::current();
        $tels = $contact ? (array) json_decode((string) $contact->tel, true) : [];
        return [
            'name' => 'فروشگاه '.config('setting.brand.name'),
            'address' => optional($contact)->address,
            'phone' => optional($contact)->sender_phone ?: ($tels[0] ?? null),
        ];
    }
}
