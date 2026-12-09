<?php

namespace App\Libraries;

use App\Models\FileSize;
use App\Models\Banner;
use App\Models\Category;
use App\Models\File;
use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Spatie\LaravelImageOptimizer\Facades\ImageOptimizer;

class FileManager
{
    const IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    const VIDEO_EXTENSIONS = ['mp4', 'webm', 'mkv'];

    /** Uploads one file or an array of files; returns the File (or the last one for arrays). */
    public static function add($size, $alt, $files, $data = [])
    {
        $size = $size ? FileSize::find($size) : null;
        $file = null;
        foreach (is_array($files) ? $files : [$files] as $upload)
            $file = self::store($upload, $size, $alt);
        return $file;
    }

    /**
     * Saves an upload under a name of its own (never over another file).
     * Images given a size are fitted into it (see fit()); images without one keep their size
     * (very large ones are scaled down to 2000px).
     */
    public static function store(UploadedFile $upload, $size = null, $alt = null)
    {
        $extension = strtolower($upload->getClientOriginalExtension());
        $isVideo = in_array($extension, self::VIDEO_EXTENSIONS);
        $dir = public_path($isVideo ? 'video' : 'img');
        if (!file_exists($dir))
            mkdir($dir, 0777, true);
        $name = self::uniqueName($dir, pathinfo($upload->getClientOriginalName(), PATHINFO_FILENAME), $extension);

        if ($isVideo) {
            $upload->move($dir, $name);
        }
        else {
            $image = Image::make($upload->path());
            try { $image->orientate(); } catch (\Throwable $e) { /* no EXIF data */ }
            if ($size) {
                $image = self::fit($image, $size);
            }
            elseif ($image->width() > 2000) {
                $image->resize(2000, null, function ($constraint) { $constraint->aspectRatio(); });
            }
            $image->save($dir.'/'.$name, 85);
        }

        return File::create([
            'url' => $name,
            'size_id' => optional($size)->id,
            'type' => $isVideo ? 'VIDEO' : 'IMAGE',
            'alt' => $alt,
        ]);
    }

    /**
     * The image fitted into the size on white, keeping its proportions. Small images are enlarged to
     * fill it, and for square sizes (product photos, icons) a plain white or transparent border is cut
     * off first, so the product fills the frame instead of sitting small in its middle.
     */
    public static function fit($image, FileSize $size)
    {
        if ($size->width == $size->height) {
            try {
                $corner = $image->pickColor(0, 0);
                if ($corner[3] < .1)
                    $image->trim('transparent');
                elseif (min($corner[0], $corner[1], $corner[2]) >= 235)
                    $image->trim('top-left', null, 8);
            } catch (\Throwable $e) { /* a blank image: nothing to cut */ }
        }
        $image->resize($size->width, $size->height, function ($constraint) {
            $constraint->aspectRatio();
        });
        return Image::canvas($size->width, $size->height, '#ffffff')->insert($image, 'center');
    }

    /** "my photo (1).JPG" -> "my-photo-1.jpg", or "my-photo-1-2.jpg" when that name is taken. */
    private static function uniqueName($dir, $base, $extension)
    {
        $base = trim(preg_replace('/[^\p{L}\p{N}_-]+/u', '-', $base), '-_');
        $base = mb_substr($base, 0, 60) ?: 'file';
        $name = $base.'.'.$extension;
        for ($i = 2; file_exists($dir.'/'.$name) || File::where('url', $name)->exists(); $i++)
            $name = $base.'-'.$i.'.'.$extension;
        return $name;
    }

    /** How many places use the file (product galleries, categories, banners, blogs, SEO texts). */
    public static function usage(File $file)
    {
        return $file->models()->count()
            + DB::table('banners')->where('file_id', $file->id)->count()
            + DB::table('blogs')->where('image', $file->id)->count()
            + DB::table('seo_texts')->where('file_id', $file->id)->count();
    }

    /** What the panel media manager needs to show a file. */
    public static function toJson(File $file)
    {
        return [
            'id' => $file->id,
            'type' => strtolower($file->type),
            'url' => $file->type == 'VIDEO' ? Helper::video($file->url) : Helper::image($file->url),
            'name' => $file->url,
            'alt' => $file->alt,
            'size' => $file->size ? $file->size->width.'×'.$file->size->height : null,
        ];
    }

    /** Largest file one upload request can carry (the smaller of PHP's two limits). */
    public static function maxUploadBytes()
    {
        $bytes = function ($value) {
            $value = trim((string) $value);
            $unit = strtolower(substr($value, -1));
            $number = (float) $value;
            return (int) ($unit == 'g' ? $number * 1073741824 : ($unit == 'm' ? $number * 1048576 : ($unit == 'k' ? $number * 1024 : $number)));
        };
        $limits = array_filter([$bytes(ini_get('upload_max_filesize')), $bytes(ini_get('post_max_size'))]);
        return $limits ? min($limits) : 0;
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

    /** Stores an uploaded image in public/img/site under a fresh "<prefix>-xxxx" name; returns the path for Helper::image(). */
    public static function uploadAs(UploadedFile $file, $prefix)
    {
        $name = $prefix.'-'.Str::random(12).'.'.strtolower($file->getClientOriginalExtension());
        $file->move(public_path('img/site'), $name);
        return 'site/'.$name;
    }

    /** Deletes a file stored by uploadAs() with the same prefix; any other path (shared images, links) is left alone. */
    public static function removeUpload($path, $prefix)
    {
        if($path && Str::startsWith($path, 'site/'.$prefix.'-') && file_exists(public_path('img/'.$path)))
            unlink(public_path('img/'.$path));
    }

    public static function remove($file)
    {
        $path = public_path(($file->type == 'VIDEO' ? 'video/' : 'img/').$file->url);
        if(file_exists($path)){
            unlink($path);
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
