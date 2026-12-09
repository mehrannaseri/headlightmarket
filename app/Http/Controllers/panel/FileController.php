<?php

namespace App\Http\Controllers\panel;

use App\Libraries\Helper;
use App\Models\FileSize;
use App\Http\Controllers\Controller;
use App\Libraries\FileManager;
use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Mail\Transport\SesTransport;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\ValidationException;
use Spatie\LaravelImageOptimizer\Facades\ImageOptimizer;

class FileController extends Controller
{
    public function index()
    {
        // the grid itself is loaded by the media manager from library()
        $sizes = FileSize::all();
        return view('panel.file.index', compact('sizes'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'images' => 'required',
            'alt' => 'nullable|string'
        ]);
        if($validator->fails())
            throw new ValidationException($validator);

        FileManager::add($request->size, $request->alt, $request->file('images'));
        return back()->with('success', 'فایل آپلود شد');
    }

    public function addSize(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'width' => 'required|numeric',
            'height' => 'required|numeric',
        ]);
        if($validator->fails())
            throw new ValidationException($validator);
        $size = FileSize::getSize($request);
        if($size AND $request->id == 0)
            return back()->with('warning', 'وجود دارد');
        if($request->id == 0)
            FileSize::create($request->all());
        else
            FileSize::where('id', $request->id)->update($request->only(['name', 'width', 'height']));
        return back()->with('success', 'اضافه شد');
    }

    public function Optimize()
    {
        $files = File::where('optimized', 0)->get();
        if(! $files)
            return back()->with('warning', 'فایل جدیدی برای بهینه کردن وجود ندارد');
        foreach ($files as $file){
            $size = \filesize(storage_path('app\\public\\'.str_replace('/', "\\", $file->url)));
            ImageOptimizer::optimize(storage_path('app\\public\\'.str_replace('/', "\\", $file->url)));
            $file->update([
                'optimized' => 1
            ]);
            $new_size = \filesize(storage_path('app\\public\\'.str_replace('/', "\\", $file->url)));
            dd($size - $new_size);
        }
    }

    public function delete($id)
    {
        $file = File::findOrFail($id);
        $usage = FileManager::usage($file);
        if($usage > 0)
            return response()->json(['code' => 0, 'class' => 'error', 'msg' => 'این فایل در '.$usage.' جا استفاده شده و قابل حذف نیست'], 422);

        FileManager::remove($file);

        return response()->json(['code' => 100, 'class' => 'success', 'msg' => 'فایل حذف شد']);
    }

    /** Media manager grid: newest first, 40 at a time. type: image | video | all */
    public function library(Request $request)
    {
        $type = $request->input('type', 'image');
        $files = File::with('size')
            ->when($type !== 'all', function($query) use ($type){ $query->where('type', $type === 'video' ? 'VIDEO' : 'IMAGE'); })
            ->when($request->filled('q'), function($query) use ($request){
                $q = '%'.trim($request->q).'%';
                $query->where(function($query) use ($q){ $query->where('url', 'like', $q)->orWhere('alt', 'like', $q); });
            })
            ->when($request->filled('size'), function($query) use ($request){
                $request->size === 'none' ? $query->whereNull('size_id') : $query->where('size_id', $request->size);
            })
            ->orderByDesc('id')
            ->paginate(40);

        return response()->json([
            'items' => $files->getCollection()->map(function($file){ return FileManager::toJson($file); })->values(),
            'next' => $files->hasMorePages(),
        ]);
    }

    /** Upload from the media manager (any form that needs a picture, or the files page). */
    public function upload(Request $request)
    {
        $limit = round(FileManager::maxUploadBytes() / 1048576, 1);
        $request->validate([
            'files' => 'required|array|max:20',
            'files.*' => 'file|mimes:'.implode(',', array_merge(FileManager::IMAGE_EXTENSIONS, FileManager::VIDEO_EXTENSIONS)),
            'size' => 'nullable|integer|exists:file_size,id',
            'alt' => 'nullable|string|max:190',
        ], [
            'files.required' => 'فایلی دریافت نشد؛ شاید حجمش از سقف '.$limit.' مگابایت سرور بیشتر است',
            'files.*.uploaded' => 'آپلود نشد؛ حجم فایل از سقف '.$limit.' مگابایت سرور بیشتر است',
            'files.*.mimes' => 'فقط عکس (jpg، png، webp، gif) و فیلم (mp4، webm، mkv) قابل آپلود است',
        ]);

        $size = $request->filled('size') ? FileSize::find($request->size) : null;
        $items = [];
        foreach($request->file('files') as $upload)
            $items[] = FileManager::toJson(FileManager::store($upload, $size, $request->alt));

        return response()->json(['items' => $items]);
    }
}
