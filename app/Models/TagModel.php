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

    /** Sets the tags of $request->model (a class the controller has checked) to $request->tag */
    public static function add($request)
    {
        $model = $request->model::withTrashed()->find($request->id);
        if(! $model)
            return false;
        $model->tags()->sync($request->tag ?? []);
        return true;
    }
}
