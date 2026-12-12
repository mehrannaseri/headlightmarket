<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Libraries\FileManager;
use App\Libraries\Seo;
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
    /** SEO of the pages without a model of their own (App\Libraries\Seo::PAGES). */
    public function pages()
    {
        $metaTags = MetaTag::where('model_id', 0)->whereIn('model_type', array_keys(Seo::PAGES))->get()->keyBy('model_type');
        return view('panel.seo.pages', ['pages' => Seo::PAGES, 'metaTags' => $metaTags]);
    }

    public function editPage($key)
    {
        abort_unless(array_key_exists($key, Seo::PAGES), 404);
        $page = Seo::PAGES[$key];
        $metaTag = MetaTag::where('model_type', $key)->where('model_id', 0)->first();
        return view('panel.seo.page', compact('key', 'page', 'metaTag'));
    }

    public function savePage($key, Request $request)
    {
        abort_unless(array_key_exists($key, Seo::PAGES), 404);
        $data = $this->validate($request, [
            'title' => 'nullable|max:191',
            'description' => 'nullable|max:1000',
            'canonical' => 'nullable|url|max:1000',
            'index' => 'nullable|in:0,1',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'canonical.url' => 'لینک canonical باید یک آدرس کامل (https://...) باشد',
            'image.mimes' => 'تصویر اشتراک گذاری باید jpg، png یا webp باشد',
            'image.max' => 'حجم تصویر اشتراک گذاری حداکثر ۲ مگابایت است',
        ]);

        $metaTag = MetaTag::firstOrNew(['model_type' => $key, 'model_id' => 0]);
        $image = $metaTag->image;
        if($request->hasFile('image') || $request->boolean('remove_image')){
            FileManager::removeUpload($image, 'seo');
            $image = null;
        }
        if($request->hasFile('image'))
            $image = FileManager::uploadAs($request->file('image'), 'seo');

        $metaTag->fill([
            'title' => isset($data['title']) ? trim($data['title']) : null,
            'description' => isset($data['description']) ? trim($data['description']) : null,
            'canonical' => $data['canonical'] ?? null,
            // same column as the model pages: 1 = index, 0 = noindex, empty = the page's default
            'no_index' => isset($data['index']) ? (int) $data['index'] : null,
            'image' => $image,
        ]);

        // nothing left to override: back to the defaults
        if(collect($metaTag->only(['title', 'description', 'canonical', 'no_index', 'image']))->filter(function($value){ return $value !== null && $value !== ''; })->isEmpty()){
            if($metaTag->exists)
                $metaTag->delete();
        }
        else
            $metaTag->save();

        return redirect('panel/setting')->with('success', 'سئو صفحه «'.Seo::PAGES[$key]['label'].'» ذخیره شد');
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
