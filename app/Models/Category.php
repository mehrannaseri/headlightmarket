<?php

namespace App\Models;

use App\Traits\FaqTrait;
use App\Traits\MetaTagTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Category extends Model
{
    use MetaTagTrait, FaqTrait;
    use SoftDeletes;
    protected $guarded = [];
    public function image()
    {
        return $this->morphOne('App\Models\FileModel', 'model');
    }

    public function seo_text()
    {
        return $this->morphOne(SeoText::class, 'model');
    }

    public function file()
    {
        return $this->image()->with('data');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class);
    }

    public function child()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function scopeLast_child()
    {
        return $this->where('parent_id', $this->id)->orderByDesc('id');
    }

    /** Ids of this category and all of its subcategories (their coding starts with this one's). */
    public function descendantIds()
    {
        if(! $this->coding)
            return collect([$this->id]);
        return self::where('coding', 'like', $this->coding.'%')->pluck('id');
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function attributes()
    {
        return $this->belongsToMany(Attribute::class);
    }

    public function addAttribute($attributes)
    {
        $new_attr = [];
        foreach ($attributes as $att){
            $new_attr[$att] = ['created_at' => Carbon::now(), 'updated_at' => Carbon::now()];
        }

        return $this->attributes()->sync($new_attr);
    }

    public function removeAttribute($id)
    {
        return $this->attributes()->detach($id);
    }

    public static function getForMenu()
    {
        return self::with(['child' => function($query){
//                $query->where('in_menu', 1);
        }])->where('in_menu', 1)->get();
    }


    public static function changeChildParents($old_parent, $new_parent, $coding)
    {

        $categories = self::where('parent_id', $old_parent)->get();
        $i = 10;
        foreach ($categories as $category){
            $category->update([
                'coding' => $coding.$i,
            ]);
            $i++;
        }
    }
}
