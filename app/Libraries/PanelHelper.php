<?php


namespace App\Libraries;


use App\Models\Blog;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Product;
use App\Models\Tag;

class PanelHelper
{
    public static function newComment()
    {
        return Comment::where('status', 0)->count();
    }

    public static function getClass($type, $id)
    {
        switch($type){
            case "App\Models\Category" :
                $model = Category::with('faq_schema')->find($id);
                break;
            case "App\Models\Product" :
                $model = Product::with('faq_schema')->withTrashed()->find($id);
                break;
            case "App\Models\Tag" :
                $model = Tag::with('faq_schema')->find($id);
                break;
            case "App\Models\Blog" :
                $model = Blog::with('faq_schema')->withTrashed()->find($id);
                break;
            default :
                $model = '';
                break;
        }

        return $model;
    }
}
