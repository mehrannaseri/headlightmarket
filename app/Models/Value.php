<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Value extends Model
{
    protected $guarded = [];
    public $timestamps = false;
    public function attribute()
    {
        return $this->belongsTo(Attribute::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class);
    }

    public static function get_products($products)
    {
        return self::whereHas('attribute', function($query){
            $query->where('show_on_filter', 1);
        })
        ->whereHas('products' , function($query) use($products){
            $query->whereIn('id' , $products);
        })->get();
    }

    public static function add($attribute, $value)
    {
        $query = self::where('value', 'LIKE', '%'.$value.'%')
            ->where('attribute_id', $attribute->id)->first();
        if(! $query){
            return $attribute->values()->create([
                'value' => $value
            ]);
        }
        else
            return 0;
    }

}
