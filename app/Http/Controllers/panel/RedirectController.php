<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\Redirect;
use Illuminate\Http\Request;

class RedirectController extends Controller
{
    /**
     * Display a listing of the resource.

     */
    public function index()
    {
        $urls = Redirect::orderByDesc('created_at')->paginate(10);
        return view('panel.redirect.index', compact('urls'));
    }

    /**
     * Show the form for creating a new resource.
     *
     */
    public function create()
    {
        return view('panel.redirect.add');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'old' => 'required',
            'new' => 'nullable'
        ],[
            'old.required' => 'آدرس قبلی را وارد کنید',
            'new.required' => 'آدرس جدید را وارد کنید'
        ]);

        Redirect::add($request);
        return redirect('panel/redirects')->with('success', 'اضافه شد');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $url = Redirect::find($id);
        if(! $url)
            return back()->with('danger', 'خطایی رخ داد');

        return view('panel.redirect.edit', compact('url'));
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
        $url = Redirect::find($id);
        if(! $url)
            return back()->with('danger', 'خطایی رخ داد');
        $url->edit($request);
        return redirect('panel/redirects')->with('success', 'انجام شد');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $url = Redirect::find($id);
        if($url)
            $url->delete();
        return back()->with('warning', 'حذف شد');
    }
}
