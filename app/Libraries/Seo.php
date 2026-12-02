<?php


namespace App\Libraries;


use App\Models\MetaTag;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\URL;
use Morilog\Jalali\CalendarUtils;
use Morilog\Jalali\Jalalian;

class Seo
{
    public static function metaTag($model_type, $model_id =0, $model = [])
    {
        //cache()->forget($model_type.'_'.$model_id.'_meta_cached');
        //cache()->forget($model_type.'_meta_cached');
        if(! cache()->has($model_type.'_'.$model_id.'_meta_cached')){
            if($model)
                $meta_tag = $model->metaTag;
            else
                $meta_tag = MetaTag::where('model_type', $model_type)->where('model_id', $model_id)->first();

            $result = '<meta charset="utf-8">';
            if($meta_tag){
                if($meta_tag->title != NULL)
                    $title = $meta_tag->title;
                else
                    $title = (new static)->title($model_type, $model);

                $result .= '<title>'.$title.'</title>';

                if($meta_tag->description != NULL)
                    $description = $meta_tag->description;
                else
                    $description = (new static)->description($model_type, $model);

                $result .= '<meta name="description" content="'.$description.'" />';

                if($meta_tag->canonical != NULL)
                    $canonical = $meta_tag->canonical;
                else
                    $canonical = (new static)->canonical($model_type, $model);

                $result .= '<link rel="canonical" href="'.$canonical.'" />';

                if($meta_tag->no_index === 0)
                    $result .= '
                        <meta name="robots" content="Noindex, Nofollow" />';
                else
                    $result .= '
                        <meta name="robots" content="index, follow" />';

            }
            else{
                $title = (new static)->title($model_type, $model);
                $description = (new static)->description($model_type, $model);
                $canonical = (new static)->canonical($model_type, $model);
                $result .= "<title>{$title}</title>
                    <meta name='description' content='{$description}'>
                    <link rel='canonical' href='{$canonical}' /><meta name='robots' content='index, follow' />";
            }

            $result .= (new static)->openGraph($title, $description, $canonical, $model_type, $model);

            cache()->set($model_type.'_'.$model_id.'_meta_cached', $result);
        }
        else{
            $result = cache()->get($model_type.'_'.$model_id.'_meta_cached');
        }

        return $result;
    }



    private function openGraph($title, $description, $url, $model_type, $model)
    {
        return '<meta property="og:locale" content="fa_IR" />
                <meta property="og:title" content="'.$title.'" />
                <meta property="og:description" content="'.$description.'" />
                <meta property="og:type" content="'.(new static)->type($model_type).'" />
                <meta property="og:url" content="'.$url.'" />
                <meta property="og:image" content="'.(new static)->image($model_type, $model).'" />';
    }

    private function title($model_type, $model = [])
    {
        $brand = config('setting.brand.name');

        switch ($model_type){
            case 'Home' :
                $content = "$brand | فروشگاه تخصصی چراغ و کاسه چراغ خودرو";
            break;
            case 'Cart' :
                $content = "سبد خرید | $brand";
                break;
            case 'Blog' :
                $content = "مجله $brand | راهنمای خرید و نگهداری چراغ خودرو";
            break;
            case 'About' :
                $content = "درباره $brand";
            break;
            case 'App\Models\Product' :
                $content = sprintf("قیمت و خرید %s | %s", $model->name, $brand);
            break;
            case 'App\Models\Category' :
                $content = sprintf("قیمت و خرید %s | %s", $model->title, $brand);
            break;
            case 'App\Models\Blog' :
                $content = "$model->title | $brand";
            break;
            case 'App\Models\Tag' :
                $content = "$model->title";
            break;
        }
        return $content;
    }
    private function description($model_type, $model = [])
    {
        $brand = config('setting.brand.name');

        switch ($model_type){
            case 'Home' :
                $content = "خرید انواع چراغ جلو، چراغ عقب (خطر)، کاسه چراغ، طلق، چراغ مه‌شکن و لامپ LED و زنون برای خودروهای داخلی و خارجی از فروشگاه $brand. ضمانت اصالت کالا، بهترین قیمت و ارسال سریع به سراسر کشور.";
            break;
            case 'Cart' :
                $content = "";
                break;
            case 'Blog' :
                $content = "راهنمای خرید چراغ خودرو، مقایسه لامپ‌های هالوژن، زنون و LED، آموزش تعویض و آب‌بندی کاسه چراغ و نکات نگهداری را در مجله $brand بخوانید.";
            break;
            case 'About' :
                $content = "آشنایی با $brand؛ مرجع تخصصی عرضه چراغ، کاسه چراغ و لامپ خودرو. داستان شکل‌گیری، ماموریت ما و تعهد به کیفیت و رضایت مشتریان.";
            break;
            case 'App\Models\Product' :
                $content = 'خرید '.$model->name.' با بهترین قیمت در '.$brand.'. مشاهده مشخصات کامل، خودروهای سازگار و قیمت '.$model->name.' همراه با تضمین اصالت کالا و ارسال سریع به سراسر کشور';
            break;
            case 'App\Models\Category' :
                $content = sprintf('خرید انواع %s اصل و درجه‌یک با بهترین قیمت در فروشگاه %s. ارسال سریع به سراسر ایران همراه با ضمانت اصالت کالا و تضمین سازگاری با خودروی شما.', $model->title, $brand);
            break;
            case 'App\Models\Blog' :
                $content = " در این مطلب، مقاله ای با موضوع $model->title  برای شما کاربران عزیز آماده کرده ایم";
            break;
            case 'App\Models\Tag' :
                $content = '';
                break;
        }

        return  $content;
    }

    private function canonical($model_type, $model = [])
    {
        return url()->current();
    }

    private function type($model_type)
    {

        if(in_array($model_type, ['Blog','App\Models\Blog'])) {
            $type = 'article';
        }
        else
            $type = 'website';

        return $type;
    }



    private function image($model_type, $model)
    {
        $content = asset('js/images/og-headlight.jpg');
        switch ($model_type){
            case 'Blog':
            case 'About':
            case 'App\Models\Tag':
            case 'Home' :
                $content = asset('js/images/og-headlight.jpg');
                break;
            case 'App\Models\Product' :
                // products without images keep the default share image
                $file = $model->files->first();
                if($file && $file->data)
                    $content = Helper::image($file->data->url);
                break;
            case 'App\Models\Category' : //TODO: upload image for categories
                $content = asset('js/images/og-headlight.jpg');
                break;
            case 'App\Models\Blog' :
                $file = $model->file;
                $content = Helper::image($file->url);
                break;
        }

        return  $content;
    }
}
