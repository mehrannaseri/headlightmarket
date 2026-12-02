<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $guarded = [];
    public function schema()
    {
        return $this->morphTo();
    }

    public static function add($model, $data)
    {
        return $model->faq_schema()->create([
            'data' => $data
        ]);
    }
    public static function edit($model, $data)
    {
        return $model->faq_schema()->update([
            'data' => $data
        ]);
    }
}
