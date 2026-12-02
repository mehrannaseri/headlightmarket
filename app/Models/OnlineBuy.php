<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlineBuy extends Model
{
    protected $table = 'online_buy';
    protected $guarded = [];

    public function user()
    {
        return $this->hasOne(User::class);
    }

    public function product()
    {
        return $this->hasOne(Product::class);
    }
}
