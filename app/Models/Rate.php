<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Rate extends Model
{
    protected $guarded = [];
    public function model()
    {
        return $this->morphTo();
    }

    public static function add($model, $request)
    {
        $model->rates()->create([
            'user_id' => auth()->check() ? auth()->id() : null,
            'ip' => $request->getClientIp(),
            'value' => $request->value
        ]);
        $sum = $model->rates()->sum('value');
        $count = $model->rates()->count();
        $rate = round($sum / $count, 1);
        return array($rate, $count);
    }
}
