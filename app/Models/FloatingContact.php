<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * A floating contact button (WhatsApp, Telegram, Rubika, ...) in the corner of the site.
 * `value` is a phone number, an id or a full link, depending on the type.
 */
class FloatingContact extends Model
{
    const CACHE_KEY = 'floating_contacts';

    // label, button color, what goes in `value`, and the link prefix for ids
    const TYPES = [
        'whatsapp' => ['label' => 'واتساپ', 'color' => '#25d366', 'hint' => 'شماره موبایل، مثلا 09121234567', 'base' => 'https://wa.me/'],
        'telegram' => ['label' => 'تلگرام', 'color' => '#229ed9', 'hint' => 'آیدی بدون @ یا شماره موبایل', 'base' => 'https://t.me/'],
        'rubika' => ['label' => 'روبیکا', 'color' => '#7b2ff7', 'hint' => 'آیدی بدون @', 'base' => 'https://rubika.ir/'],
        'bale' => ['label' => 'بله', 'color' => '#13a88a', 'hint' => 'آیدی بدون @', 'base' => 'https://ble.ir/'],
        'eitaa' => ['label' => 'ایتا', 'color' => '#f7882f', 'hint' => 'آیدی بدون @', 'base' => 'https://eitaa.com/'],
        'instagram' => ['label' => 'اینستاگرام', 'color' => '#e1306c', 'hint' => 'آیدی بدون @', 'base' => 'https://instagram.com/'],
        'phone' => ['label' => 'تماس تلفنی', 'color' => '#4f46e5', 'hint' => 'شماره تلفن یا موبایل', 'base' => 'tel:'],
        'link' => ['label' => 'لینک دلخواه', 'color' => '#475569', 'hint' => 'لینک کامل، مثلا https://...', 'base' => ''],
    ];

    protected $guarded = ['id'];

    protected $casts = ['status' => 'boolean'];

    public function scopeActive($query)
    {
        return $query->where('status', 1)->orderBy('position')->orderBy('id');
    }

    /** Active buttons for the site, cached until the panel changes them. */
    public static function visible()
    {
        return cache()->rememberForever(self::CACHE_KEY, function(){
            return self::active()->get();
        });
    }

    public static function forgetCache()
    {
        cache()->forget(self::CACHE_KEY);
    }

    public function getLabelAttribute()
    {
        return $this->title ?: (self::TYPES[$this->type]['label'] ?? '');
    }

    public function getColorAttribute()
    {
        return self::TYPES[$this->type]['color'] ?? '#14161b';
    }

    public function getUrlAttribute()
    {
        $value = trim($this->value);
        if(preg_match('~^https?://~i', $value))
            return $value;

        switch($this->type){
            case 'whatsapp':
                return 'https://wa.me/'.self::internationalNumber($value);
            case 'telegram':
                // a phone number opens the chat by number, anything else is an id
                return preg_match('/^[+0-9۰-۹٠-٩\s-]+$/u', $value)
                    ? 'https://t.me/+'.self::internationalNumber($value)
                    : 'https://t.me/'.ltrim($value, '@');
            case 'phone':
                return 'tel:'.preg_replace('/[^0-9+]/', '', self::latinDigits($value));
            case 'link':
                return Str::startsWith($value, ['tel:', 'mailto:', 'sms:']) ? $value : 'https://'.$value;
            default:
                return (self::TYPES[$this->type]['base'] ?? '').ltrim($value, '@');
        }
    }

    /** 0912..., +98912..., 0098912... or 912... => 98912... */
    public static function internationalNumber($number)
    {
        $number = preg_replace('/\D/', '', self::latinDigits($number));
        if(Str::startsWith($number, '00'))
            return substr($number, 2);
        if(Str::startsWith($number, '0'))
            return '98'.substr($number, 1);
        if(strlen($number) == 10 && Str::startsWith($number, '9'))
            return '98'.$number;
        return $number;
    }

    private static function latinDigits($value)
    {
        return strtr($value, [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ]);
    }
}
