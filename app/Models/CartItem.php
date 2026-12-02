<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CartItem extends Model
{
    use HasFactory;

    protected $guarded = ['id'];



    public function product()
    {
        return $this->belongsTo(Product::class);
    }



    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id')->withTrashed();
    }



    public function satisfaction()
    {
        return $this->hasOne(BuyerComment::class);
    }
}
