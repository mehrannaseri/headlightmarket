<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\Value;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class AttributeController extends Controller
{
    public function index()
    {
        $attributes = Attribute::get();
        return view('panel.attribute.index', compact('attributes'));
    }

    public function get_value($id)
    {
        $attribute = Attribute::with('values')->find($id);
        return View::make('panel.part.value', compact('attribute'))->render();
    }

    public function add_value(Attribute $attribute, Request $request)
    {
        if(trim((string) $request->title) === '')
            return response()->json(['class' => 'error', 'msg' => 'عنوان مقدار را وارد کنید']);

        $value = Value::add($attribute, $request->title, $this->color($request));
        if($value){
            return response()->json([
                'class' => 'success',
                'msg' => 'افزوده شد',
                'data' => $this->get_value($attribute->id),
                'value' => $value->only(['id', 'value', 'color']),
            ]);
        }
        else{
            return response()->json([
                'class' => 'error',
                'msg' => 'وجود دارد',
                'data' => $this->get_value($attribute->id)
            ]);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'display' => 'nullable|in:'.implode(',', array_keys(Attribute::DISPLAYS)),
        ]);
        if($validator->fails()) {
            return back()->withErrors($validator);
        }
        $attribute = Attribute::where('name', trim($request->title))->first();
        if($attribute)
            return back()->withErrors('وجود دارد');
        else{
            Attribute::create([
                'name' => trim($request->title),
                'display' => $request->input('display', 'button'),
            ]);
            return back()->with('success' , 'اضافه شد');
        }

    }

    public function update($id, Request $request)
    {
        $attribute = Attribute::find($id);
        if(! $attribute)
            return back()->with('danger', 'خطا');
        $this->validate($request, ['display' => 'nullable|in:'.implode(',', array_keys(Attribute::DISPLAYS))]);
        $attribute->update(['name' => $request->title, 'display' => $request->input('display', $attribute->display)]);
        return back()->with('success', 'ویرایش شد');
    }

    public function updateValue($id, Request $request)
    {
        $value = Value::find($id);
        if(! $value)
            return response()->json([
                'class' => 'error',
                'msg' => 'یافت نشد',
            ]);
        $value->value = $request->title;
        $value->color = $this->color($request);
        $value->save();
        return response()->json([
            'class' => 'success',
            'msg' => 'ویرایش شد',
            'data' => $this->get_value($value->attribute_id)
        ]);

    }

    public function destroyValue($id)
    {
        $value = Value::find($id);
        if(! $value)
            return back()->with('danger', 'یافت نشد');
        if($value->variants()->withTrashed()->exists())
            return back()->with('danger', 'این مقدار در ترکیب های قیمت محصولات (یا سفارش ها) استفاده شده و قابل حذف نیست');
        $value->products()->detach();
        $value->delete();
        return back()->with('success' , 'حذف شد');
    }

    public function destroy($id)
    {
        $attribute = Attribute::find($id);
        if(! $attribute)
            return back()->with('danger', 'یافت نشد');
        $values = $attribute->values;
        $usedByVariants = $values->contains(function($value){ return $value->variants()->withTrashed()->exists(); });
        if($usedByVariants)
            return back()->with('danger', 'مقدارهای این ویژگی در ترکیب های قیمت محصولات (یا سفارش ها) استفاده شده و قابل حذف نیست');
        foreach ($values as $value){
            $value->products()->detach();
        }
        $attribute->values()->delete();
        $attribute->delete();
        return back()->with('success' , 'حذف شد');
    }

    private function color(Request $request)
    {
        $color = $request->input('color');
        return is_string($color) && preg_match('/^#[0-9a-fA-F]{6}$/', $color) ? strtolower($color) : null;
    }
}
