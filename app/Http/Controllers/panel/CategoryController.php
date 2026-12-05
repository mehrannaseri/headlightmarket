<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Libraries\FileManager;
use App\Libraries\Helper;
use App\Models\Attribute;
use App\Models\Category;
use App\Models\FileModel;
use App\Models\SeoText;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categories = Category::with('parent', 'file')
            ->orderByDesc('created_at')->withTrashed()->paginate(10);

        return view('panel.category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $cats = Category::get(['id', 'title']);
        return view('panel.category.add', compact('cats'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
        ]);
        if($validator->fails()) {
            return back()->withErrors($validator);
        }

        $cat = Category::withTrashed()->find($request->parent);

        $coding = Helper::coding($cat);

        $category = Category::create([
            'title' => $request->title,
            'parent_id' => $request->parent,
            'coding' => $coding
        ]);
        $category->addMetaTag($request);
        if($request->filled('images') and $request->has('images')){
            $category->file()->create(['file_id' => $request->images]);
        }

        cache()->forget('menu_cached');
        return back()->with('success','اضافه شد');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $category = Category::with('file', 'metaTag')->find($id);
        $cats = Category::get(['id', 'title']);
        return view('panel.category.edit', compact('cats', 'category'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required'
        ]);
        if($validator->fails())
            throw new ValidationException($validator);
        $category = Category::with('file')->find($id);
        if($request->filled('images') and $request->has('images')){
            if(is_null($category->image)){
                FileModel::create([
                    'file_id' => $request->images,
                    'model_type' => get_class($category),
                    'model_id' => $category->id,
                ]);
            }
            else{
                $category->image->update([
                    'file_id' => $request->images
                ]);
            }
        }
        $parent = $category->parent_id;
        $coding = $category->coding;
        if($category->parent_id != $request->parent){
            if($request->has('parent') AND $request->parent != 0){
                $parent_cat = Category::find($request->parent);
                $coding = Helper::coding($parent_cat, $category);
                Category::changeChildParents($category->id, $parent_cat->id, $coding);
                $parent = $request->parent;
            }
            else{
                $parent = NULL;
                $coding = Helper::coding(Category::find($parent), $category);
            }
        }



        $category->update([
            'title' => $request->title,
            'parent_id' => $parent,
            'coding' => $coding
        ]);
        if($category->metaTag){
            $category->editMetaTag($request);
        }
        else{
            $category->addMetaTag($request);
        }
        cache()->forget('menu_cached');

        return back()->with('success', 'ویرایش شد');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $category = Category::find($id);
        if(! $category)
            return back()->with('danger', 'خطا');
        $category->delete();

        return back()->with('success', 'حذف شد');
    }

    public function active($id)
    {
        $category = Category::withTrashed()->find($id);
        if(! $category)
            return back()->with('danger', 'خطا');
        $category->restore();

        return back()->with('success', 'فعال شد');
    }

    public function AddMenu(Request $request)
    {
        $category = Category::withTrashed()->find($request->id);
        if(! $category)
            return response()->json(['status' => 'danger', 'msg' => 'خطای داخلی']);
        $category->update([
            'in_menu' => $request->status
        ]);
        cache()->forget('menu_cached');
        return response()->json(['status' => 'success', 'msg' => 'انجام شد']);
    }
    public function Select(Request $request)
    {
        $category = Category::withTrashed()->find($request->id);
        if(! $category)
            return response()->json(['status' => 'danger', 'msg' => 'خطای داخلی']);
        $category->update([
            'selected' => $request->status
        ]);
        return response()->json(['status' => 'success', 'msg' => 'انجام شد']);
    }

    /** Show the category under «نوع قطعه» in the vehicle finder. */
    public function Finder(Request $request)
    {
        $category = Category::withTrashed()->find($request->id);
        if(! $category)
            return response()->json(['status' => 'danger', 'msg' => 'خطای داخلی']);
        $category->update([
            'in_finder' => $request->status ? 1 : 0
        ]);
        return response()->json(['status' => 'success', 'msg' => 'انجام شد']);
    }

    /** Products of the category can be added to the cart and paid online (otherwise "call for price"). */
    public function OnlinePay(Request $request)
    {
        $category = Category::withTrashed()->find($request->id);
        if(! $category)
            return response()->json(['status' => 'danger', 'msg' => 'خطای داخلی']);
        $category->update([
            'online_pay' => $request->status ? 1 : 0
        ]);
        return response()->json(['status' => 'success', 'msg' => 'انجام شد']);
    }
}
