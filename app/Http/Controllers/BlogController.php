<?php

namespace App\Http\Controllers;

use App\Libraries\Helper;
use App\Libraries\SchemaGenerator;
use App\Models\Blog;
use App\Models\MetaTag;
use App\Models\Social;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\SchemaOrg\Schema;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $socials = Social::all(['name', 'link']);

        $hits = Blog::with('active_comments', 'file', 'metaTag')
            ->where('publication_at', '<=', \Morilog\Jalali\Jalalian::now()->format('Y-m-d  H:i:s'))
            ->orWhere('publication_at', NULL)->orderByDesc('view')->limit(4)->get();
        $blogs =  Blog::getList()->paginate(6);


        return view('blogs', compact('socials', 'hits', 'blogs'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($title)
    {
        $metaTag = MetaTag::where('flag', $title)->where('model_type', "App\Models\Blog")->first();
        if($metaTag){
            if(isset($_GET['check']) AND $_GET['check'] == true AND Auth::guard('admin')->check())
                $blog = Blog::withTrashed()->with('metaTag', 'file', 'tags','active_comments.replies')
                    ->where('publication_at', '<=', \Morilog\Jalali\Jalalian::now()->format('Y-m-d H:i:s'))->find($metaTag->model_id);
            else{
                $blog = Blog::with('metaTag', 'file', 'tags','active_comments.replies')
                    ->where('publication_at', '<=', \Morilog\Jalali\Jalalian::now()->format('Y-m-d  H:i:s'))->find($metaTag->model_id);
            }
        }
        else{
            if(isset($_GET['check']) AND $_GET['check'] == true AND Auth::guard('admin')->check())
                $blog = Blog::withTrashed()->with('metaTag', 'file', 'tags','active_comments.replies')->where('title', str_replace('-', ' ', $title))->first();
            else
                $blog = Blog::with('metaTag', 'file', 'tags','active_comments.replies')->where('title', str_replace('-', ' ', $title))->first();
        }

        if(! $blog)
            return abort(404);
        if($blog->metaTag !== NULL AND $blog->metaTag->flag != NULL AND $title != $blog->metaTag->flag)
            return redirect(Helper::link($blog), 301);

        $blog->increment('view');

        $tags = $blog->tags->pluck('id')->toArray();

        $related_blogs = Blog::with('metaTag', 'file', 'tags','active_comments.replies')
            ->where('publication_at', '<=', \Morilog\Jalali\Jalalian::now()->format('Y-m-d  H:i:s'))
            ->orWhere('publication_at', NULL)
        ->whereHas('tags', function($query) use ($tags){
            $query->whereIn('tag_id', $tags);
        })->where('id' ,'!=', $blog->id)->limit(3)->get();

        $last_blogs = Blog::with('metaTag', 'file', 'tags','active_comments.replies')
            ->where('publication_at', '<=', \Morilog\Jalali\Jalalian::now()->format('Y-m-d  H:i:s'))
            ->orWhere('publication_at', NULL)->orderByDesc('created_at')->limit(4)->get();

        $blog_schema = SchemaGenerator::blog($blog);

        return view('blog_detail', compact('blog', 'blog_schema', 'related_blogs', 'last_blogs'));
    }
}
