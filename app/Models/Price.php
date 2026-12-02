<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Price extends Model
{
    protected $guarded = [];
    public $timestamps = false;

    protected static function booted()
    {
        static::addGlobalScope('active', function (Builder $builder) {
            $builder->whereNull('end_at');
        });
    }

    public static function max($products)
    {
        return self::whereIn('product_id' , $products)
            ->where('end_at' , NULL)->max('value');//TODO : check user currency
    }

    public static function min($products)
    {
        return self::whereIn('product_id' , $products)
            ->where('end_at' , NULL)->min('value'); //TODO : check user currency
    }



    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

}
