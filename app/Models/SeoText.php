<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoText extends Model
{
    protected $table = 'seo_texts';
    protected $guarded = [];

    public function model()
    {
        return $this->morphTo();
    }

    public function file()
    {
        return $this->belongsTo(File::class);
    }

    public static function edit($model, $request)
    {
        $model->seo_text()->update([
            'file_id' => $request->images,
            'summary' => $request->summary,
            'text' => $request->text
        ]);
    }

    public static function add($model, $request)
    {
        $model->seo_text()->create([
            'file_id' => $request->images,
            'summary' => $request->summary,
            'text' => $request->text
        ]);
    }
}
