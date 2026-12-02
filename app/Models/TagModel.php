<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TagModel extends Model
{
    protected $table = 'taggables';
    protected $guarded = [];

    public function tags()
    {
        return $this->belongsTo(Tag::class);
    }

    public static function add($request)
    {
        $model = $request->model::find($request->id);
        $model->tags()->sync($request->tag);
    }
}
