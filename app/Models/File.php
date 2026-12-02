<?php

namespace App\Models;

use App\Models\FileSize;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class File extends Model
{
    protected $guarded = [];

    public function size()
    {
        return $this->belongsTo(FileSize::class);
    }

    public function models()
    {
        return $this->hasMany(FileModel::class);
    }

    public function model()
    {
        return $this->hasOne(FileModel::class);
    }

    public static function add($path, $alt, $size, $type, $oldPath = null)
    {
        $file = self::where('url', $path)
            ->where('type', $type)
            ->where('size_id', $size)
            ->first();

        if(! is_null($oldPath)){
            $old_file = self::where('url', $oldPath)
                ->where('type', $type)
                ->where('size_id', $size)
                ->first();

            if($old_file){
                $old_file->update([
                    'url' => $path,
                ]);

                Storage::disk('s3')->delete($oldPath);

                $file = $old_file;

            }
        }

        if(!$file and is_null($oldPath))
            $file = self::create([
                'url' => $path,
                'size_id' => $size,
                'type' => $type,
                'alt' => $alt
            ]);

        return $file;
    }
}
