<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\Title;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class TitleController extends Controller
{
    public function index()
    {
        $titles = Title::paginate(10);
        return view('panel.title.index', compact('titles'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|max:191|unique:titles,title'
        ], [], ['title' => 'عنوان']);
        if($validator->fails())
            throw new ValidationException($validator);
        Title::create([
            'title' => $request->title,
        ]);
        return back()->with('success', 'اضافه شد');
    }
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:titles,id',
            'title' => 'required|max:191|unique:titles,title,'.(int) $request->id
        ], [], ['title' => 'عنوان']);
        if($validator->fails())
            throw new ValidationException($validator);
        $title = Title::find($request->id);
        $title->title = $request->title;
        $title->save();
        return back()->with('success', 'ویرایش شد');
    }
}
