<?php

namespace App\Models;

use App\Libraries\Helper;
use Illuminate\Database\Eloquent\Model;

/**
 * A payment gateway offered at checkout; `name` is the key App\ThirdParty\Payment\Payer knows.
 * Switched on and off by hand in the database, so it is read fresh on every request (no cache).
 * Callbacks of orders already sent to a gateway are verified whatever its status.
 */
class PaymentGateway extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['status' => 'boolean'];

    public function scopeActive($query)
    {
        return $query->where('status', 1)->orderBy('position')->orderBy('id');
    }

    public static function activeNames()
    {
        return self::active()->pluck('name')->all();
    }

    public static function isActive($name)
    {
        return self::where('name', $name)->where('status', 1)->exists();
    }

    public function getLogoUrlAttribute()
    {
        if(! $this->logo)
            return null;
        return preg_match('~^https?://~i', $this->logo) ? $this->logo : Helper::image($this->logo);
    }
}
