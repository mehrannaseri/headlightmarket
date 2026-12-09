<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public $perPage = 12;
    public function index()
    {
        $blogs = Blog::withTrashed()->with('file', 'writer')->orderByDesc('created_at')->paginate($this->perPage);
        return view('panel.blog.index', compact('blogs'));
    }

    public function create()
    {
        return view('panel.blog.add');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required',
            'detail' => 'required',
        ],[
            'title.required' => 'عنوان محصول را وارد کنید',
            'detail.required' => 'جزئیات محصول را وارد کیند',
            'flag.required' => 'پیوند یکتای محصول را وارد کنید',
            'flag.unique' => 'پیوند یکتای وارد شده از قبل وجود دارد',
            'meta_title.required' => 'متا تگ عنوان را وارد کنید',
            'description.required' => 'متاتگ توضیحات را وارد کنید',
        ]);

        $blog = Blog::add($request);
        $blog->addMetaTag($request);
        $blog->delete();
        return redirect('panel/blog')->with('success', 'مقاله جدید اضافه شد');
    }

    public function edit($id)
    {
        $blog = Blog::withTrashed()->with('file')->find($id);
        return view('panel.blog.edit', compact('blog'));
    }

    public function update($id, Request $request)
    {
//        $request->offsetSet('flag', str_replace(' ', '-', $request->flag));
        $this->validate($request, [
            'title' => 'required',
            'detail' => 'required',
        ],[
            'title.required' => 'عنوان محصول را وارد کنید',
            'detail.required' => 'جزئیات محصول را وارد کیند',
            'flag.required' => 'پیوند یکتای محصول را وارد کنید',
            'flag.unique' => 'پیوند یکتای وارد شده از قبل وجود دارد',
            'meta_title.required' => 'متا تگ عنوان را وارد کنید',
            'description.required' => 'متاتگ توضیحات را وارد کنید',
        ]);
        $blog = Blog::withTrashed()->find($id);
        $blog->edit($request);
        if($blog->metaTag){
            $blog->editMetaTag($request);
        }
        else{
            $blog->addMetaTag($request);
        }
        return back()->with('success', 'ویرایش شد');
    }

    public function destroy($id)
    {
        $blog = Blog::find($id);
        if(! $blog)
            return back()->with('danger', 'خطایی رخ داد');
        $blog->delete();
        return back()->with('success', 'مقاله حذف شد');
    }
    public function active($id)
    {
        $blog = Blog::withTrashed()->find($id);
        if(! $blog)
            return back()->with('danger', 'خطا');
        $blog->restore();
        return back()->with('success', 'فعال شد');
    }

    public function publication(Request $request)
    {
        // jalali "1405/09/15 10:30" from the date picker, stored as "1405-09-15 10:30:00"
        $date = strtr((string) $request->publication_at, ['۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9']);
        if(! preg_match('~^(\d{4})[/-](\d{1,2})[/-](\d{1,2})(?:\s+(\d{1,2}):(\d{1,2}))?~', trim($date), $m)
            || ! \Morilog\Jalali\CalendarUtils::checkDate((int) $m[1], (int) $m[2], (int) $m[3]))
            return back()->with('danger', 'تاریخ انتشار معتبر نیست');
        $publication_at = sprintf('%04d-%02d-%02d %02d:%02d:00', $m[1], $m[2], $m[3], min((int) ($m[4] ?? 0), 23), min((int) ($m[5] ?? 0), 59));
        $blog = Blog::withTrashed()->findOrFail($request->blog);
        $blog->publication_at = $publication_at;
        $blog->save();
        return back()->with('success', 'انجام شد');
    }
}
