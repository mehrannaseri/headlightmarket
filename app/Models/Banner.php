<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    public function file()
    {
        return $this->belongsTo(File::class);
    }

    public static function getSlider()
    {
        return self::with('file.model')->where('type', 'slide')
            ->orderByDesc('id')->get();
    }

    public static function getBanners($position, $count)
    {
        return self::with('file.model')->where('type', 'banner')
            ->where('position', $position)
            ->limit($count)->get();
    }
}
