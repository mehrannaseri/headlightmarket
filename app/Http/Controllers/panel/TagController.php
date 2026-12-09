<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Product;
use App\Models\SeoText;
use App\Models\Tag;
use App\Models\TagModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TagController extends Controller
{
    public function index($model, $id)
    {
        if(strcasecmp($model, 'product') == 0){
            $model = Product::withTrashed()->find($id);
            $title = 'افزودن تگ برای محصول : '.optional($model)->name;
        }
        elseif(strcasecmp($model, 'blog') == 0){
            $model = Blog::withTrashed()->find($id);
            $title = 'افزودن تگ برای مقاله :  '.optional($model)->title;
        }
        if(! is_object($model))
            return back()->with('danger', 'پیدا نشد');

        $m_tags = $model->tags->pluck('id')->toArray();

        $tags = Tag::where('status', 1)->orderByDesc('created_at')->get();

        return view('panel.tag.index', compact('model', 'tags', 'title', 'm_tags'));
    }
    public function store(Request $request)
    {
        $tag = Tag::where('title', 'LIKE', '%'.$request->title.'%')->first();
        if(! $tag){
            Tag::create([
                'title' => $request->title,
                'status' => 1
            ]);
        }
        return back()->with('success' , 'اضافه شد');
    }

    public function addTag(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer',
            'model' => ['required', Rule::in([Product::class, Blog::class])],
            // no ticked tag clears them all
            'tag' => 'nullable|array',
            'tag.*' => 'integer|exists:tags,id'
        ]);
        if($validator->fails())
            throw new ValidationException($validator);

        if(! TagModel::add($request))
            return back()->with('danger', 'پیدا نشد');
        return back()->with('success' , 'برچسب ها ذخیره شد');
    }

    public function list()
    {
        $tags = Tag::orderByDesc('created_at')->paginate(10);
        return view('panel.tag.list', compact('tags'));
    }

    public function Addnew()
    {
        return view('panel.tag.add');
    }

    public function saveNew(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|unique:tags'
        ],[
            'title.required' => 'عنوان تگ را وارد کنید',
            'title.unique' => 'عنوان تگ تکراری است'
        ]);
        $tag = Tag::add($request);
        if($request->meta_title != '' OR $request->flag != '' OR $request->description != '' OR $request->canonical != '')
            $tag->addMetaTag($request);
        return redirect('panel/tags')->with('sccess', 'تگ جدید اضافه شد');
    }

    public function edit($id)
    {
        $tag = Tag::with('metaTag')->find($id);
        if(! $tag)
            return back()->with('danger', 'خطای داخلی');
        return view('panel.tag.edit', compact('tag'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'title' => 'required|unique:tags,title,'.$id
        ],[
            'title.required' => 'عنوان تگ را وارد کنید',
            'title.unique' => 'عنوان تگ تکراری است'
        ]);
        $tag = Tag::with('metaTag')->find($id);
        if(! $tag)
            return back()->with('danger', 'خطای داخلی');
        $tag->edit($request);
        if($tag->metaTag)
            $tag->editMetaTag($request);
        else
            $tag->addMetaTag($request);
        return back()->with('success', 'ویرایش شد');

    }

    public function remove($id)
    {
        $tag = Tag::find($id);
        if(! $tag)
            return back()->with('danger', 'خطای داخلی');
        $tag->status = 0;
        $tag->save();
        return back()->with('success', 'تگ غیر فعال شد');
    }
    public function active($id)
    {
        $tag = Tag::find($id);
        if(! $tag)
            return back()->with('danger', 'خطای داخلی');
        $tag->status = 1;
        $tag->save();
        return back()->with('success', 'تگ فعال شد');
    }

    public function AddMenu(Request $request)
    {
        $tag = Tag::find($request->id);
        if(! $tag)
            return response()->json(['status' => 'danger', 'msg' => 'خطای داخلی']);
        $tag->update([
            'in_menu' => $request->status
        ]);
        cache()->forget('menu_cached');
        return response()->json(['status' => 'success', 'msg' => 'انجام شد']);
    }

    public function delete($id)
    {
        $tag = Tag::find($id);

        if(! $tag)
            return back()->with('danger', 'خطای داخلی');
        $tag->models()->delete();
        $tag->delete();
        return back()->with('success', 'تگ حذف شد');
    }
}
