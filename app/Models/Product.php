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
        return $this->morphMany('App\Models\FileModel', 'model')->images();
    }

    public function file()
    {
        return $this->morphOne('App\Models\FileModel', 'model')->images();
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



    /** Attributes the product varies by (e.g. رنگ, پایه), in display order. */
    public function variant_attributes()
    {
        return $this->belongsToMany(Attribute::class, 'product_variant_attributes')
            ->withPivot('position')->orderBy('product_variant_attributes.position');
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class)->with('values', 'price');
    }

    public function isVariable()
    {
        return $this->variant_attributes->isNotEmpty();
    }

    /** Car models the product fits (vehicle finder). */
    public function carModels()
    {
        return $this->belongsToMany(CarModel::class)->with('brand');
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
                'special_offer' => $request->boolean('special_offer'),
            ]);
        }
        catch (\Exception $exception){
            DB::rollBack();
        }

    }

    public function addPrice($price)
    {

        try{
            $this->prices()->whereNull('variant_id')->update(['end_at' => Carbon::now()]);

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
        $data = [];
        foreach (array_filter(array_map('intval', (array) $images)) as $image) {
            $data[] = ['file_id' => $image];
        }

        if ($data)
            $this->files()->createMany($data);
    }

    /** Makes the gallery exactly these files, in this order (the first one is the main picture). */
    public function syncImages(array $fileIds)
    {
        $fileIds = array_values(array_unique(array_filter(array_map('intval', $fileIds))));
        if($this->files()->orderBy('id')->pluck('file_id')->map(function($id){ return (int) $id; })->all() === $fileIds)
            return;
        $this->files()->delete();
        foreach($fileIds as $fileId)
            $this->files()->create(['file_id' => $fileId]);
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

    /** The "special offers" of the home page: in stock, and picked in the panel or with a running discount. */
    public function scopeOnOffer(Builder $builder)
    {
        return $builder->where('quantity', '>', 0)->where(function($query){
            $query->where('special_offer', 1)->orWhereHas('discount');
        });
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
            'special_offer' => $request->boolean('special_offer'),
        ];
        // stock of a variable product is the sum of its variants (see saveVariants)
        if(! $this->isVariable())
            $data['quantity'] = $request->quantity;

        return $this->update($data);
    }

    /**
     * Makes $attributeIds (in display order) the attributes the product varies by.
     * $variants: [combination key => ['values' => [value_id, ...], 'price' => int, 'quantity' => int]]
     * Combinations left out are soft deleted. Prices follow the existing history pattern
     * (the old row gets end_at, a new row is created).
     */
    public function saveVariants(array $attributeIds, array $variants)
    {
        $this->variant_attributes()->sync(collect(array_values($attributeIds))->mapWithKeys(function($id, $position){
            return [$id => ['position' => $position]];
        })->all());
        $this->unsetRelation('variant_attributes');

        $existing = $this->hasMany(ProductVariant::class)->withTrashed()->with('price')->get()->keyBy('combination');

        foreach($existing as $key => $variant){
            if(! isset($variants[$key]) && ! $variant->trashed()){
                $variant->prices()->update(['end_at' => Carbon::now()]);
                $variant->delete();
            }
        }

        $total = 0;
        foreach($variants as $key => $row){
            $price = (int) $row['price'];
            $quantity = (int) $row['quantity'];
            $total += $quantity;

            $variant = $existing->get($key);
            if(! $variant){
                $variant = $this->hasMany(ProductVariant::class)->create(['combination' => $key, 'quantity' => $quantity]);
                $variant->values()->sync($row['values']);
            }
            else{
                if($variant->trashed())
                    $variant->restore();
                $variant->update(['quantity' => $quantity]);
            }

            $current = $variant->price;
            if($current && $current->value == $price)
                continue;
            if($current)
                $current->update(['end_at' => Carbon::now()]);

            $this->prices()->create([
                'value' => $price,
                'variant_id' => $variant->id,
                'start_at' => Carbon::now(),
            ]);
        }

        $this->update(['quantity' => $total]);
    }

    /**
     * Turns the product back to a single-price product (the base price row is kept).
     */
    public function clearVariants()
    {
        $this->prices()->whereNotNull('variant_id')->update(['end_at' => Carbon::now()]);
        $this->hasMany(ProductVariant::class)->delete();
        $this->variant_attributes()->detach();
        $this->unsetRelation('variant_attributes');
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



    public function getVariantPrice(ProductVariant $variant)
    {
        $this->loadMissing('discount');
        $variable = $variant->price;
        $offer = 0;
        $price = 0;
        $discount = 0;
        if($variable AND $variable->value != NULL)
            $price = $variable->value;
        if($variable AND $variable->value != NULL AND $this->discount){
            $discount = intval(($variable->value * $this->discount->value) / 100);
            $offer = $variable->value - $discount;
        }
        if($variable AND $variable->value == NULL AND $variable->detail != NULL){
            $price = $variable->detail;
        }
        if($offer == 0){
            $offer = $price;
        }


        return \App\Libraries\Helper::sellingPrices($price, $offer);
    }



}
