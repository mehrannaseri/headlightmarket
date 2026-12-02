<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Libraries\FileManager;
use App\Models\Banner;
use App\Models\Category;
use App\Models\File;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::with('file')->paginate(10);
        return view('panel.banner.index', compact('banners'));
    }

    public function create()
    {
        $products = Product::all();
        $categories = Category::all();
        return view('panel.banner.add', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:slide,banner',
            'images' => 'required',
            'model_type' => 'nullable|in:Category,Product',
            'model_id' => 'nullable',
            'alternate' => 'required',
            'show_on_mobile51' => 'required_if:type,slide|in:0,1'
        ]);
        $banner = new Banner();

        if($validator->fails())
            throw new ValidationException($validator);


        $file = File::find($request->images);

        if(filled($request->model_type)){
            if($request->model_type == 'Category'){
                $morph = Category::find($request->model_id);
            }
            else{
                $morph = Product::find($request->model_id);
            }
            $file->models()->create([
                'model_type' => get_class($morph),
                'model_id' => $morph->id
            ]);
        }


        $banner->file_id = $file->id;
        $banner->type = $request->type;
        $banner->position = $request->position;
        $banner->alternate = $request->alternate;
        $banner->show_on_mobile51 = $request->type === 'slide' ? $request->input('show_on_mobile51', 1) : 1;
        $banner->save();
        return redirect('panel/banners')->with('success', 'اضافه شد');
    }

    public function updateVisibility(Request $request, $id)
    {
        $request->validate(['show_on_mobile51' => 'required|in:0,1']);
        $banner = Banner::where('type', 'slide')->findOrFail($id);
        $banner->show_on_mobile51 = $request->show_on_mobile51;
        $banner->save();
        return back()->with('success', 'وضعیت نمایش ذخیره شد');
    }

    public function destroy($id)
    {
        $banner = Banner::with('file')->find($id);
        if(! $banner)
            return back()->with('danger' , 'خطایی رخ داد');
        optional(optional($banner->file)->model)->delete();
        $banner->delete();
        return back()->with('success' , 'حذف شد');
    }
}
