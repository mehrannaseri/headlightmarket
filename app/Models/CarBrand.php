<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarBrand extends Model
{
    protected $guarded = ['id'];

    public function models()
    {
        return $this->hasMany(CarModel::class)->orderBy('position')->orderBy('id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1)->orderBy('position')->orderBy('id');
    }
}
