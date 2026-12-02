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
}
