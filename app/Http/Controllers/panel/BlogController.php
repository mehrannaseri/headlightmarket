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
        $date = explode(' ', $request->publication_at);
        $publication_at = $date[1].' '.$date[0];
        $blog = Blog::withTrashed()->findOrFail($request->blog);
        $blog->publication_at = $publication_at;
        $blog->save();
        return back()->with('success', 'انجام شد');
    }
}
