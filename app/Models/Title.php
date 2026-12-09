<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Title extends Model
{
    /** Group for specifications saved without one */
    const DEFAULT = 'مشخصات فنی';

    protected $guarded = [];

    public function specifications()
    {
        return $this->hasMany(Specification::class);
    }
}
