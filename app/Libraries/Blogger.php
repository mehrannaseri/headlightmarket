<?php


namespace App\Libraries;


class Blogger
{
    public static function Info($blog, $float = 0)
    {
        return '<span class="'.($float == 0 ? 'col-xs-12 padding_x_0' : '').' detail"><span class="date">'.explode(' ', $blog->publication_at)[0].'</span><span class="comment"><i class="far fa-comment"></i> '.sizeof($blog->active_comments).'</span></span>';
    }
}
