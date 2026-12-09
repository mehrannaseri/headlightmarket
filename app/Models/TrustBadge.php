<?php

namespace App\Models;

use App\Libraries\Helper;
use Illuminate\Database\Eloquent\Model;

/**
 * A trust seal or licence in the footer: either a picture with a link (opened in a tab or a popup,
 * as Samandehi and the gateways ask) or the raw HTML snippet the issuer hands out.
 * `image` is a path under public/img or a full URL (Enamad and Samandehi serve their own logos).
 */
class TrustBadge extends Model
{
    const CACHE_KEY = 'trust_badges';

    const TYPES = [
        'image' => 'تصویر و لینک',
        'code' => 'کد HTML',
    ];

    protected $guarded = ['id'];

    protected $casts = ['status' => 'boolean', 'popup' => 'boolean'];

    public function scopeActive($query)
    {
        return $query->where('status', 1)->orderBy('position')->orderBy('id');
    }

    /** Active badges for the footer, cached until the panel changes them. */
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

    public function getImageUrlAttribute()
    {
        if(! $this->image)
            return null;
        return preg_match('~^https?://~i', $this->image) ? $this->image : Helper::image($this->image);
    }
}
