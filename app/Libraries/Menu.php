<?php

namespace App\Libraries;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\URL;

class Menu
{
    public static $showed = [];
    public static function generate()
    {
        if(! cache()->has('menu_cached')){
            $categories = Category::getForMenu();

            $tags = Tag::where('in_menu', 1)->get();

            $main_menu = $categories->merge($tags);

            $result = '<li class="home hover custom_active"><a href="'.URL::asset('').'">خانه</a></li>';
            $result .= '<li class="hover"><a href="'.URL::asset('shop').'">فروشگاه</a></li>';
            foreach($main_menu as $menu){
                if(! in_array($menu->id, self::$showed)){
                    array_push(self::$showed, $menu->id);
                    $result .= '<span class="close-menu"></span><li class="'.(isset($menu->child) && sizeof($menu->child) > 0 ? 'with-sub-menu': '').' hover">
                           <a href="'.Helper::link($menu).'"><strong>'.$menu->title.'</strong>'. (isset($menu->child) && sizeof($menu->child) > 0 ? '<b class="caret"></b>': '').'</a>';
                    if(isset($menu->child) && sizeof($menu->child) > 0){
                        $result .= (new static())->firstSubMenu($menu->child);
                    }
                }

            }
            $result .= '<li class="hover"><a target="_blank" href="'.URL::asset('blog').'">وبلاگ</a></li>';
            $result .= '<li class="hover"><a href="'.URL::asset('tracking').'">پیگیری سفارش</a></li>';
            cache()->set('menu_cached', $result);
        }
        else{
            $result = cache()->get('menu_cached');
        }


        return $result;
    }

    public function firstSubMenu($menu)
    {
        $result = '
                    <div class="sub-menu" style="width: 30%; right: auto;">
                        <div class="content col-lg-pull-2" >
                            <div class="row col-lg-pull-2">';
        foreach($menu as $sub_menu){
            array_push(self::$showed, $sub_menu->id);
            $result .= '
                                    <div style="width: 90%" class="col-md-3 col-lg-3">
                                        <div class="column">
                                        <a href="'.Helper::link($sub_menu).'" class="title-submenu">'.$sub_menu->title.'</a>';
            $result .= (new static())->getSubMenu($sub_menu->id);
            $result .= '</div>
                                    </div>';

        }
        $result.= '</div>
                        </div>
                    </div>';
        return $result;
    }

    public function getSubMenu($id)
    {
        $result = '';
        $sub_sub_menu = Category::where('parent_id', $id)->where('in_menu', 1)->get();
        if(sizeof($sub_sub_menu) > 0){
            $result .= '<div><ul class="row-list">';
            foreach ($sub_sub_menu as $s_menu){
                $result .= '<li><a href="'.Helper::link($s_menu).'">'.$s_menu->title.'</a></li>';
            }
            $result .= '</ul></div>';
        }
        return $result;
    }
}
