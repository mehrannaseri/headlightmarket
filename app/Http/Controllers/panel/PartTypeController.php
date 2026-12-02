<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\PartType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Part types (چراغ جلو، کاسه چراغ، لامپ LED ...) used by products and the vehicle finder.
 */
class PartTypeController extends Controller
{
    public function index()
    {
        $partTypes = PartType::withCount('products')->orderBy('position')->orderBy('id')->get();
        return view('panel.part-type.index', compact('partTypes'));
    }

    public function store(Request $request)
    {
        PartType::create($this->data($request));
        return back()->with('success', 'نوع قطعه اضافه شد');
    }

    public function update($id, Request $request)
    {
        $partType = PartType::findOrFail($id);
        $partType->update($this->data($request, $partType->id));
        return back()->with('success', 'نوع قطعه ویرایش شد');
    }

    public function destroy($id)
    {
        $partType = PartType::withCount('products')->findOrFail($id);
        if($partType->products_count > 0)
            return back()->with('danger', 'محصولاتی با این نوع قطعه ثبت شده اند؛ به جای حذف، غیرفعالش کنید');
        $partType->delete();
        return back()->with('success', 'نوع قطعه حذف شد');
    }

    private function data(Request $request, $ignoreId = null)
    {
        $data = $this->validate($request, [
            'name' => ['required', 'max:60', Rule::unique('part_types', 'name')->ignore($ignoreId)],
            'position' => 'nullable|integer|min:0|max:65535',
        ], [
            'name.required' => 'نام نوع قطعه را وارد کنید',
            'name.unique' => 'این نوع قطعه از قبل وجود دارد',
        ]);

        return [
            'name' => trim($data['name']),
            'position' => (int) ($data['position'] ?? 0),
            'status' => $request->boolean('status'),
        ];
    }
}
