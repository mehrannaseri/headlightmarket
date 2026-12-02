<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\HomeSection;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HomeSectionController extends Controller
{
    public function index()
    {
        $sections = HomeSection::with('contents.content')->get();

        return view('panel.home_section.index', compact('sections'));

    }

    public function create()
    {
        $busy_positions = HomeSection::get(['position'])->pluck('position')->toArray();

        $free_positions = array_diff(HomeSection::POSITIONS, $busy_positions);

        $products = Product::all();

        return view('panel.home_section.add', compact( 'products', 'busy_positions', 'free_positions'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'position' => 'required|numeric|between:1,6',
            'contents' => 'required|array',
            'contents.*' => 'required|numeric'
        ]);
        if($validator->fails()) {
            return back()->withErrors($validator);
        }

        $section = HomeSection::create([
            'title' => $request->title,
            'position' => $request->position
        ]);

        $product = Product::find($request->contents[0]);
        foreach ($request->contents as $content){
            $section->contents()->create([
                'content_id' => $content,
                'content_type' => get_class($product)
            ]);
        }

        return back()->with('success','اضافه شد');
    }

    public function show($id)
    {
        $homeSection = HomeSection::with('contents')->find($id);

        $busy_positions = HomeSection::get(['position'])->pluck('position')->toArray();

        $free_positions = HomeSection::POSITIONS;

        $products = Product::all();

        return view('panel.home_section.edit', compact( 'homeSection','products', 'busy_positions', 'free_positions'));
    }

    public function update($id, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'position' => 'required|numeric|between:1,6',
            'contents' => 'required|array',
            'contents.*' => 'required|numeric'
        ]);
        if($validator->fails()) {
            return back()->withErrors($validator);
        }

        $section = HomeSection::with('contents')->findOrFail($id);

        $section->update([
            'title' => $request->title,
            'position' => $request->position
        ]);

        $section->contents()->delete();

        $product = Product::find($request->contents[0]);
        foreach ($request->contents as $content){
            $section->contents()->create([
                'content_id' => $content,
                'content_type' => get_class($product)
            ]);
        }

        return back()->with('success','ویرایش  شد');
    }

    public function delete($id)
    {
        $homeSection = HomeSection::with('contents')->find($id);

        $homeSection->contents()->delete();
        $homeSection->delete();

        return back()->with('success','حذف  شد');
    }
}
