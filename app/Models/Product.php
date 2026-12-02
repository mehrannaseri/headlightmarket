<?php

namespace App\Models;

use App\Traits\CommentTrait;
use App\Traits\FaqTrait;
use App\Traits\MetaTagTrait;
use App\Traits\RateTrait;
use App\Traits\SectionContentTrait;
use App\Traits\TagTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use App\Filters\ProductFilter;

class Product extends Model
{
    use RateTrait, FaqTrait;
    use TagTrait;
    use MetaTagTrait;
    use CommentTrait;
    use SectionContentTrait;
    use SoftDeletes;
    protected $guarded = [];
    public function files()
    {
        return $this->morphMany('App\Models\FileModel', 'model');
    }

    public function file()
    {
        return $this->morphOne('App\Models\FileModel', 'model');
    }

    public function advantage()
    {
        return $this->hasOne(Advantage::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function prices()
    {
        return $this->hasMany(Price::class);
    }

    public function discount()
    {
        return $this->hasOne(Discount::class)->where('expire_at', '>=',  now())->orderByDesc('id');
    }

    public function price()
    {
        return $this->hasOne(Price::class)->where('end_at', null)->orderBy('value');
    }



    public function variable_prices()
    {
        return $this->prices()->with('variable')->whereNotNull('value_id')->where('end_at', null);
    }



    public function variable()
    {
        return $this->belongsTo(Attribute::class, 'variable_attribute');
    }

    public function specifications()
    {
        return $this->hasMany(Specification::class);
    }

    public function values()
    {
        return $this->belongsToMany(Value::class , 'product_value');
    }


    public static function add($request)
    {
        try{
            return self::create([
                'name' => $request->title,
                'model' => $request->model,
                'detail' => $request->detail,
                'quantity' => $request->quantity,
            ]);
        }
        catch (\Exception $exception){
            DB::rollBack();
        }

    }

    public function addPrice($price)
    {

        try{
            $this->prices()->whereNull('value_id')->update(['end_at' => Carbon::now()]);

            $this->prices()->create([
                'value' => (is_numeric($price) ? $price : null),
                'detail' => (!is_numeric($price) ? $price : null),
                'start_at' => Carbon::now(),
            ]);
        }
        catch (\Exception $exception){
            DB::rollBack();
        }

    }


    public function addImages($images)
    {
        $i = 0;
        foreach ($images as $image) {
            $data[$i]['file_id'] = $image;
            $i++;
        }

        $this->files()->createMany($data);
    }

    public function addDiscount($discount, $expire_at)
    {
        try{
            $this->discount()->create([
                'value' => $discount,
                'expire_at' => $expire_at,
            ]);
        }
        catch (\Exception $exception){
            DB::rollBack();
        }
    }

    public static function by_category($cats)
    {
        return self::whereHas('categories', function($query) use ($cats){
            $query->whereIn('id', $cats);
        })->pluck('id')->toArray();
    }

    public function scopeFilter(Builder $builder, $filter)
    {
        return (new ProductFilter($filter))->filter($builder);
    }

    public function addAttribute($values)
    {
        return $this->values()->sync($values);
    }

    public function edit($request)
    {
        $data = [
            'name' => $request->title,
            'model' => $request->model,
            'detail' => $request->detail,
        ];
        // stock of a variable product is the sum of its variants (see saveVariants)
        if(is_null($this->variable_attribute))
            $data['quantity'] = $request->quantity;

        return $this->update($data);
    }

    /**
     * Makes $attributeId the price-affecting attribute of the product.
     * $variants: [value_id => ['price' => int, 'quantity' => int]]
     * Prices follow the existing history pattern (old row gets end_at, a new row is created).
     */
    public function saveVariants($attributeId, array $variants)
    {
        $valueIds = Value::where('attribute_id', $attributeId)
            ->whereIn('id', array_keys($variants))->pluck('id')->all();

        $this->prices()->whereNotNull('value_id')->whereNotIn('value_id', $valueIds)
            ->update(['end_at' => Carbon::now()]);

        $total = 0;
        foreach($valueIds as $valueId){
            $price = (int) $variants[$valueId]['price'];
            $quantity = (int) $variants[$valueId]['quantity'];
            $total += $quantity;

            $current = $this->prices()->where('value_id', $valueId)->first();
            if($current && $current->value == $price){
                $current->update(['quantity' => $quantity]);
                continue;
            }
            if($current)
                $current->update(['end_at' => Carbon::now()]);

            $this->prices()->create([
                'value' => $price,
                'value_id' => $valueId,
                'quantity' => $quantity,
                'start_at' => Carbon::now(),
            ]);
        }

        $this->update(['variable_attribute' => $attributeId, 'quantity' => $total]);
    }

    /**
     * Turns the product back to a single-price product (the base price row is kept).
     */
    public function clearVariants()
    {
        $this->prices()->whereNotNull('value_id')->update(['end_at' => Carbon::now()]);
        $this->update(['variable_attribute' => null]);
    }



    public function getPrice()
    {
        $this->load('price', 'discount');
        $offer = 0;
        $price = 0;
        $discount = 0;
        if($this->price AND $this->price->value != NULL)
            $price = $this->price->value;
        if($this->price AND $this->price->value != NULL AND $this->discount){
            $discount = intval(($this->price->value * $this->discount->value) / 100);
            $offer = $this->price->value - $discount;
        }
        if($this->price AND $this->price->value == NULL AND $this->price->detail != NULL){
            $price = $this->price->detail;
        }
        if($offer == 0){
            $offer = $price;
        }


        return \App\Libraries\Helper::sellingPrices($price, $offer);
    }



    public function getVariablePrice($variable)
    {
        $this->load('discount');
        $offer = 0;
        $price = 0;
        $discount = 0;
        if($variable->value != NULL)
            $price = $variable->value;
        if($variable->value != NULL AND $this->discount){
            $discount = intval(($variable->value * $this->discount->value) / 100);
            $offer = $variable->value - $discount;
        }
        if($variable->value == NULL AND $variable->detail != NULL){
            $price = $variable->detail;
        }
        if($offer == 0){
            $offer = $price;
        }


        return \App\Libraries\Helper::sellingPrices($price, $offer);
    }



}
