<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attribute extends Model
{
    /** How the product page shows the values of a price-affecting attribute. */
    const DISPLAYS = [
        'button' => 'دکمه',
        'color' => 'رنگ (دایره رنگی)',
        'select' => 'لیست کشویی',
    ];

    protected $guarded = [];
    public function values()
    {
        return $this->hasMany(Value::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public static function generate_by_values($attrs,$values)
    {
        $attributes = self::with(['values' => function($query) use($values){
            $query->whereIn('id' , $values);
        }])->whereIn('id' , $attrs)->get();

        $attributes->each( function( $attribute){
            $attribute->setHidden(['values','created_at','updated_at']);
            $attribute->values->each(function($value){
                $value->setHidden(['attribute_id']);
            });
            $attribute->type = 'checkbox'; //TODO : get dynamic type filter
            $attribute->items = $attribute->values;
        });
        return $attributes;
    }

    public function get_values()
    {
        $values = $this->values()->get();
        $values->each(function($value){
            $value->setvisible(['id','value']);
        });
        return $values;
    }

}
