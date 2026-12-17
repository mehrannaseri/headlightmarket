<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileModel extends Model
{
    protected $table = 'file_model';
    public $timestamps = false;
    protected $guarded = [];
    public function model()
    {
        return $this->morphTo();
    }

    public function data()
    {
        return $this->belongsTo(File::class, 'file_id');
    }

    /** A banner keeps its link (the product or category it opens) in this table too: those rows are not images of that model. */
    public function scopeImages($query)
    {
        return $query->whereNotIn('file_model.file_id', Banner::select('file_id'));
    }
}
