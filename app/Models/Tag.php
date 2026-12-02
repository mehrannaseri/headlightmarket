<?php

namespace App\Models;

use App\Traits\FaqTrait;
use App\Traits\MetaTagTrait;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use MetaTagTrait, FaqTrait;
    protected $guarded = [];

    public function models()
    {
        return $this->hasMany(TagModel::class, 'tag_id');
    }
    public function products()
    {
        return $this->morphedByMany(Product::class, 'taggable');
    }
    public function blogs()
    {
        return $this->morphedByMany(Blog::class, 'taggable');
    }

    public function seo_text()
    {
        return $this->morphOne(SeoText::class, 'model');
    }

    public static function add($request)
    {
        return self::create([
            'title' => $request->title,
            'status' => 1
        ]);
    }

    public function edit($request)
    {
        return $this->update([
            'title' => $request->title
        ]);
    }
}
