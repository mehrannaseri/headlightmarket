<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileSize extends Model
{
    protected $guarded = [];
    protected $table = 'file_size';

    public static function getSize($request)
    {
        return self::where('width', $request->width)
            ->where('height', $request->height)
            ->orWhere('name', 'LIKE', $request->name)
            ->first();
    }
}
