<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetaTag extends Model
{
    protected $table = 'metatags';
    protected $guarded = [];
    public function model()
    {
        return $this->morphTo();
    }

    public static function setting($model_type)
    {
        return self::where('model_type', $model_type)->first();
    }

    public function edit($request)
    {
        $this->update([
            'title' => $request->title,
            'description' => $request->description
        ]);
    }

    public static function add($model_type, $request)
    {
        self::create([
            'title' => $request->title,
            'description' => $request->description,
            'model_type' => $model_type,
            'model_id' => 0,
        ]);
    }

    public function scopeByFlag($query, $flag)
    {
        return $query->where('flag', $flag);
    }
}
