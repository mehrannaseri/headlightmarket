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

    public function scopeByFlag($query, $flag)
    {
        return $query->where('flag', $flag);
    }
}
