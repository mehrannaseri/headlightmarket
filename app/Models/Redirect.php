<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Redirect extends Model
{
    protected $guarded = [];
    public static function add($request)
    {
        return self::create([
            'old' => $request->old,
            'new' => $request->new,
            'status_code' => $request->code != '' ? $request->code : NULL,
        ]);
    }

    public function edit($request)
    {
        return $this->update([
            'old' => $request->old,
            'new' => $request->new,
            'status_code' => $request->code != '' ? $request->code : NULL,
        ]);
    }
}
