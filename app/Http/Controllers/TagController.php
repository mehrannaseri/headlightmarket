<?php

namespace App\Http\Controllers;

use App\Libraries\Filter;
use App\Libraries\Helper;
use App\Models\Blog;
use App\Models\MetaTag;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function products($title)
    {
        $metaTag = MetaTag::where('flag', $title)->where('model_type', "App\Models\Tag")->first();
        if($metaTag){
                $tag = Tag::find($metaTag->model_id);
        }
        else{
            $tag = Tag::where('title', str_replace('-', ' ', $title))->first();
        }
        if(! $tag)
            return abort(404);
        if($tag->metaTag !== NULL AND $tag->metaTag->flag != NULL AND $title != $tag->metaTag->flag)
            return redirect(Helper::link($tag), 301);
        $products = Product::with('file', 'tags')->whereHas('tags', function($query) use ($tag){
            $query->where('tag_id', $tag->id);
        })->orderByDesc('created_at')->paginate(12);

        $related_tags = collect();
        $products->each(function($product) use (&$related_tags){
            $product->tags->each(function($tag) use (&$related_tags){
                $related_tags->add($tag);
            });
        });
        $tags = $related_tags->unique('title');

        $blogs = Blog::with('metaTag', 'file', 'tags','active_comments.replies')
            ->where('publication_at', '<=', \Morilog\Jalali\Jalalian::now()->format('Y-m-d H:i:s'))
            ->orWhere('publication_at', NULL)->whereHas('tags', function($query) use($tag){
            $query->where('tag_id', $tag->id);
        })->orderByDesc('created_at')->limit(4)->get();

        return view('tags', compact('tag', 'products', 'blogs', 'tags'));
    }

    public function blogs($title)
    {
        $metaTag = MetaTag::where('flag', $title)->where('model_type', "App\Models\Tag")->first();
        if($metaTag){
            $tag = Tag::find($metaTag->model_id);
        }
        else{
            $tag = Tag::where('title', str_replace('-', ' ', $title))->first();
        }
        if(! $tag)
            return abort(404);
        $blogs = Blog::with('metaTag', 'file', 'tags','active_comments.replies')
            ->where('publication_at', '<=', \Morilog\Jalali\Jalalian::now()->format('Y-m-d  H:i:s'))
            ->orWhere('publication_at', NULL)->whereHas('tags', function($query) use($tag){
            $query->where('tag_id', $tag->id);
        })->orderByDesc('created_at')->paginate(6);

        $products = Product::with('file')->whereHas('tags', function($query) use ($tag){
            $query->where('tag_id', $tag->id);
        })->orderByDesc('created_at')->limit(6)->get();

        return view('blog_tags', compact('tag', 'blogs', 'products'));

    }
}
