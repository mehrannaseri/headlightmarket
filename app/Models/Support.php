<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Support extends Model
{
    protected $guarded = [];
    public static function add($request)
    {
        self::create([
            'name' => $request->name,
            'mobile' => $request->mobile
        ]);
    }
    public static function list($limit)
    {
        return self::limit($limit)->offset(0)->get();
    }
}
