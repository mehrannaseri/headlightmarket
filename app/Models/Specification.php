<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Specification extends Model
{
    protected $guarded = [];

    public function title()
    {
        return $this->belongsTo(Title::class);
    }
}
