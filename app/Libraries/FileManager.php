<?php

namespace App\Libraries;

use App\Models\FileSize;
use App\Models\Banner;
use App\Models\Category;
use App\Models\File;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Intervention\Image\Facades\Image;
use Spatie\LaravelImageOptimizer\Facades\ImageOptimizer;

class FileManager
{
    public static function add($size, $alt, $files, $data = [])
    {
        $size = FileSize::find($size);

        if(is_array($files)){
            $i = 0;
            foreach ($files as $file)
            {
                $oldPath = null;
                $fileName = $file->getClientOriginalName();
                $filename = explode('.', $fileName);
                if(count($filename) > 2){
                    $oldPath = implode('.', $filename);
                    $filename[1] = $filename[2];
                }
                if(in_array($filename[1], ['mp4', 'mkv'])){
                    $fileName = $filename[0].'.'.$filename[1];
                    $path = $fileName;
                    $file->move(public_path('video'), $fileName);
                    $type = 'VIDEO';
                }
                else{
                    $fileName = $filename[0].'.'.$filename[1];

                    $data = getimagesize($file);
                    $width = ($size ? $size->width : $data[0]);
                    $height = ($size ? $size->height : $data[1]);
                    $thumb_img = Image::make($file->path());
                    $thumb_img->resize($width, $height);

                    $canvas = Image::canvas($width, $height, '#ffffff');
                    $canvas->insert($thumb_img, 'center');

                    // ایجاد پوشه در صورت عدم وجود
                    if (!file_exists(public_path('img'))) {
                        mkdir(public_path('img'), 0777, true);
                    }

                    // ذخیره تصویر در لوکال
                    $canvas->save(public_path('img/'. $fileName));

                    $type = 'IMAGE';
                    // unlink حذف شد تا فایل لوکال باقی بماند
                }

                File::add($fileName, $alt, ($size ? $size->id : NULL), $type, $oldPath);
                $i++;
            }
        }
        else{
            $oldPath = null;
            $fileName = $files->getClientOriginalName();
            $filename = explode('.', $fileName);

            if(count($filename) > 2){
                $oldPath = implode('.', $filename);
                $filename[1] = $filename[2];
            }

            if(in_array($filename[1], ['mp4', 'mkv'])){
                $fileName = $filename[0].'.'.$filename[1];
                $path = $fileName;
                $files->move(public_path('video'), $fileName);
                $type = 'VIDEO';
            }
            else{
                $fileName = $filename[0].'.'.$filename[1];
                $data = getimagesize($files);
                $width = ($size ? $size->width : $data[0]);
                $height = ($size ? $size->height : $data[1]);

                $thumb_img = Image::make($files->path());
                $thumb_img->resize($width, $height);

                $canvas = Image::canvas($width, $height, '#ffffff');
                $canvas->insert($thumb_img, 'center');

                // ایجاد پوشه در صورت عدم وجود
                if (!file_exists(public_path('img'))) {
                    mkdir(public_path('img'), 0777, true);
                }

                // ذخیره مستقیم روی پوشه public
                $canvas->save(public_path('img/'. $fileName));

                $type = 'IMAGE';
                // unlink حذف شد
            }
            return File::add($fileName, $alt, ($size ? $size->id : NULL), $type, $oldPath);
        }
    }

    public function compressImage($source, $destination, $quality) {

        $info = getimagesize($source);

        if ($info['mime'] == 'image/jpeg')
            $image = imagecreatefromjpeg($source);

        elseif ($info['mime'] == 'image/gif')
            $image = imagecreatefromgif($source);

        elseif ($info['mime'] == 'image/png')
            $image = imagecreatefrompng($source);
        elseif ($info['mime'] == 'image/webp')
            $image = imagecreatefromwebp($source);

        imagejpeg($image, $destination, $quality);
    }

    public static function upload($files)
    {
        $fileName = $files->getClientOriginalName();

        // ایجاد پوشه site در صورت عدم وجود
        if (!file_exists(public_path('img/site'))) {
            mkdir(public_path('img/site'), 0777, true);
        }

        // ذخیره فایل در public/img/site
        $files->move(public_path('img/site'), $fileName);

        return 'site/' . $fileName;
    }

    public static function remove($file)
    {
        if(file_exists(public_path('img/'.$file->url))){
            unlink(public_path('img/'.$file->url));
        }
        $file->delete();
    }

    public static function get($type, $id = 0, $size = [])
    {
        $query = File::when(sizeof($size) > 0, function($query) use ($size){
            $query->whereHas('size' , function($query) use ($size){
                $query->whereIn('width' , $size)
                    ->orwhereIn('height', $size);
            });
        });
        if(in_array(NULL, $size)){
            $query->orWhere('size_id', NULL);
        }
        $query->where('type', 'IMAGE');
        $files = $query->with('size')->orderByDesc('created_at')->get();
        return View::make('panel.part.files', compact('files', 'type', 'id'))->render();
    }

    public static function resize($model, $fileName, $width, $height)
    {
        if($model instanceof Product){
            $url = optional(optional($model->file)->data)->url;
        }
        else{
            $url = optional($model->file)->url;
        }

        $originalPath = public_path('img/' . $fileName);

        if(file_exists($originalPath)){
            $resizeDir = public_path('img/resize/' . $width . '-' . $height);
            $resizePath = $resizeDir . '/' . $fileName;

            if(!file_exists($resizePath)){
                if (!file_exists($resizeDir)) {
                    mkdir($resizeDir, 0777, true);
                }

                $img = Image::make($originalPath);

                // resize image to fixed size
                $img->resize($width, $height, function ($constraint) {
                    $constraint->aspectRatio();
                });

                $canvas = Image::canvas($width, $height, '#ffffff');
                $canvas->insert($img, 'center');
                $canvas->save($resizePath);
            }
        }
    }
}
