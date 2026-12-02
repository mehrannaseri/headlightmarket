<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * One purchasable combination of a product, e.g. color "زرد" + socket "H7".
 * Removed combinations are soft deleted so carts and orders keep pointing at them.
 */
class ProductVariant extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    public function product()
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function values()
    {
        return $this->belongsToMany(Value::class, 'product_variant_value');
    }

    public function prices()
    {
        return $this->hasMany(Price::class, 'variant_id');
    }

    /** Current price row (Price only returns rows without end_at). */
    public function price()
    {
        return $this->hasOne(Price::class, 'variant_id')->orderByDesc('id');
    }

    public static function combinationKey(array $valueIds)
    {
        $valueIds = array_map('intval', $valueIds);
        sort($valueIds);
        return implode('-', $valueIds);
    }

    /**
     * Values in the product's attribute order, e.g. [['attribute' => 'رنگ', 'value' => 'زرد'], ...]
     */
    public function labels()
    {
        $this->loadMissing('values.attribute');
        $order = optional($this->product)->variant_attributes
            ? $this->product->variant_attributes->pluck('id')->flip()
            : collect();

        return $this->values
            ->sortBy(function($value) use ($order){ return $order[$value->attribute_id] ?? PHP_INT_MAX; })
            ->map(function($value){
                return ['attribute' => optional($value->attribute)->name, 'value' => $value->value];
            })->values();
    }

    /** Short label for carts and invoices, e.g. "زرد / H7". */
    public function getTitleAttribute()
    {
        return $this->labels()->pluck('value')->implode(' / ');
    }
}
