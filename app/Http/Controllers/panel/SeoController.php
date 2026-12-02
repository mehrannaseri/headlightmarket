<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MetaTag;
use App\Models\SeoText;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Redis;
use Morilog\Jalali\Jalalian;
use Spatie\Sitemap\SitemapGenerator;

class SeoController extends Controller
{
    public function home()
    {
        $meta_tag = MetaTag::setting('Home');
        return view('panel.seo.home', compact('meta_tag'));
    }

    public function addHome(Request $request)
    {
        $meta_tag = MetaTag::setting('Home');
        if($meta_tag){
            $meta_tag->edit($request);
        }
        else{
            MetaTag::add('Home', $request);
        }
        cache()->forget('home_0_meta_cached');
        return redirect('panel/setting')->with('success', 'انجام شد');
    }

    public function text($type, $id)
    {
        if(strcasecmp($type, 'tag') == false)
            $model = Tag::with('seo_text.file')->find($id);
        elseif(strcasecmp($type, 'category') == false)
            $model = Category::withTrashed()->with('seo_text.file')->find($id);

        if(! $model)
            return back()->with('danger', 'خطای ناشناخته');
        return view('panel.seo.text', compact('model', 'type'));
    }
    public function AddSeoText($id, Request $request)
    {
        if(strcasecmp($request->model, 'tag') == false)
            $model = Tag::with('seo_text.file')->find($id);
        elseif(strcasecmp($request->model, 'category') == false)
            $model = Category::withTrashed()->with('seo_text.file')->find($id);

        if(! $model)
            return back()->with('danger', 'خطایی رخ داد');
        if($model->seo_text != NULL)
            SeoText::edit($model, $request);
        else
            SeoText::add($model, $request);
        return back()->with('success', 'تغییرات انجام شد');
    }

    public function sitemap()
    {
        $sitemapPath = public_path('sitemap.xml');
        $sitemapExists = file_exists($sitemapPath);
        $lastUpdate = null;
        if($sitemapExists){
            $sitemapLastUpdate = filemtime($sitemapPath);
            $lastUpdate = Jalalian::forge($sitemapLastUpdate)->ago();
        }

        return view('panel.seo.sitemap', compact('sitemapPath', 'sitemapExists', 'lastUpdate'));
    }

    public function addSitemap(Request $request)
    {
        Artisan::call('generate:sitemap');
        return $this->sitemap();
    }
}
