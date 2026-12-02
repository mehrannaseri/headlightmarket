<?php


namespace App\Traits;


use App\Models\Rate;

trait RateTrait
{
    public function rates()
    {
        return $this->morphMany(Rate::class, 'model');
    }
}
