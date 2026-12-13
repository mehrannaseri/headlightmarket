<?php


namespace App\Libraries;


use App\Models\Blog;
use App\Models\Category;
use App\Models\MetaTag;
use App\Models\Product;
use App\Models\Tag;

class Seo
{
    /**
     * Pages without a model of their own. Their row in metatags has model_type = the key here and
     * model_id = 0 (panel/setting); empty fields fall back to these defaults. {brand} and the page's
     * `vars` are filled in at render time, in defaults and admin text alike. `index` is the default
     * robots rule and `paginated` adds the page number to the title and canonical of ?page=2 and on.
     */
    const PAGES = [
        'Home' => [
            'label' => 'صفحه اصلی', 'path' => '/', 'index' => true,
            'title' => '{brand} | فروشگاه تخصصی چراغ و کاسه چراغ خودرو',
            'description' => 'خرید انواع چراغ جلو، چراغ عقب (خطر)، کاسه چراغ، طلق، چراغ مه‌شکن و لامپ LED و زنون برای خودروهای داخلی و خارجی از فروشگاه {brand}. ضمانت اصالت کالا، بهترین قیمت و ارسال سریع به سراسر کشور.',
        ],
        'Shop' => [
            'label' => 'فروشگاه (همه محصولات)', 'path' => '/shop', 'index' => true, 'paginated' => true,
            'title' => 'فروشگاه | {brand}',
            'description' => 'خرید انواع چراغ و قطعات روشنایی خودرو از فروشگاه {brand}؛ با فیلتر بر اساس خودرو، دسته‌بندی و قیمت، ضمانت اصالت کالا و ارسال سریع.',
        ],
        'Offers' => [
            'label' => 'پیشنهادهای ویژه', 'path' => '/offers', 'index' => true,
            'title' => 'پیشنهادهای ویژه و تخفیف‌ها | {brand}',
            'description' => 'تخفیف‌های ویژه‌ی چراغ جلو، چراغ عقب، کاسه چراغ و لامپ‌های LED و زنون در فروشگاه {brand}.',
        ],
        'Blog' => [
            'label' => 'مجله (فهرست مقالات)', 'path' => '/blog', 'index' => true, 'paginated' => true,
            'title' => 'مجله {brand} | راهنمای خرید و نگهداری چراغ خودرو',
            'description' => 'راهنمای خرید چراغ خودرو، مقایسه لامپ‌های هالوژن، زنون و LED، آموزش تعویض و آب‌بندی کاسه چراغ و نکات نگهداری را در مجله {brand} بخوانید.',
        ],
        'Search' => [
            'label' => 'نتایج جستجو', 'path' => '/search?q=چراغ', 'index' => false, 'vars' => ['q' => 'عبارت جستجو شده'],
            'title' => 'جستجوی «{q}» | {brand}',
            'description' => 'نتایج جستجوی «{q}» در محصولات و مقالات فروشگاه اینترنتی {brand}.',
        ],
        'Finder' => [
            'label' => 'نتایج جستجوی چراغ بر اساس خودرو', 'path' => null, 'index' => false, 'vars' => ['title' => 'خودرو یا دسته انتخاب شده'],
            'title' => '{title} | {brand}',
            'description' => 'خرید {title} با ضمانت اصالت کالا و ارسال سریع از فروشگاه {brand}.',
        ],
        'Cart' => [
            'label' => 'سبد خرید', 'path' => '/cart', 'index' => false,
            'title' => 'سبد خرید | {brand}',
            'description' => '',
        ],
        'Payment' => [
            'label' => 'تکمیل خرید و پرداخت', 'path' => '/payment', 'index' => false,
            'title' => 'تکمیل خرید | {brand}',
            'description' => '',
        ],
        'Factor' => [
            'label' => 'نتیجه پرداخت', 'path' => null, 'index' => false,
            'title' => 'نتیجه پرداخت - {brand}',
            'description' => '{brand}، فروشگاه تخصصی چراغ، کاسه چراغ و لامپ خودرو.',
        ],
        'Tracking' => [
            'label' => 'پیگیری سفارش', 'path' => '/tracking', 'index' => false,
            'title' => 'پیگیری سفارش - {brand}',
            'description' => 'پیگیری آنلاین وضعیت سفارش‌های خریداران از فروشگاه {brand}. جهت اطلاع از روند ارسال و کد رهگیری پستی، اطلاعات سفارش خود را وارد کنید.',
        ],
        'Login' => [
            'label' => 'ورود / ثبت‌نام', 'path' => '/login', 'index' => false,
            'title' => 'ورود | ثبت‌نام - {brand}',
            'description' => 'ورود به حساب کاربری {brand}، فروشگاه تخصصی چراغ، کاسه چراغ و لامپ خودرو.',
        ],
        'Otp' => [
            'label' => 'تایید شماره موبایل', 'path' => null, 'index' => false,
            'title' => 'تایید شماره موبایل - {brand}',
            'description' => 'ورود به حساب کاربری {brand}، فروشگاه تخصصی چراغ، کاسه چراغ و لامپ خودرو.',
        ],
        'Client' => [
            'label' => 'ناحیه کاربری مشتریان', 'path' => '/client', 'index' => false,
            'title' => 'ناحیه کاربری مشتریان {brand}',
            'description' => '',
        ],
        'Satisfaction' => [
            'label' => 'ثبت نظر خریداران', 'path' => null, 'index' => false,
            'title' => 'نظر شما درباره خرید از {brand}',
            'description' => '',
        ],
        'NotFound' => [
            'label' => 'صفحه پیدا نشد (۴۰۴)', 'path' => null, 'index' => false,
            'title' => 'یافت نشد | {brand}',
            'description' => '',
        ],
    ];

    /**
     * Defaults of the pages that have a model of their own; their row in metatags is edited in the
     * model's form (panel.part.meta_tags). Same rules as PAGES, with {name} for the product's name
     * or the category, article or tag title. The share image falls back to the model's own picture.
     */
    const MODELS = [
        Product::class => [
            'label' => 'محصول', 'index' => true,
            'title' => 'قیمت و خرید {name} | {brand}',
            'description' => 'خرید {name} با بهترین قیمت در {brand}. مشاهده مشخصات کامل، خودروهای سازگار و قیمت {name} همراه با تضمین اصالت کالا و ارسال سریع به سراسر کشور.',
        ],
        Category::class => [
            'label' => 'دسته بندی', 'index' => true, 'paginated' => true,
            'title' => 'قیمت و خرید {name} | {brand}',
            'description' => 'خرید انواع {name} اصل و درجه‌یک با بهترین قیمت در فروشگاه {brand}. ارسال سریع به سراسر ایران همراه با ضمانت اصالت کالا و تضمین سازگاری با خودروی شما.',
        ],
        Blog::class => [
            'label' => 'مقاله', 'index' => true, 'type' => 'article',
            'title' => '{name} | {brand}',
            'description' => 'مقاله «{name}» در مجله {brand}؛ راهنمای خرید، نصب و نگهداری چراغ خودرو.',
        ],
        Tag::class => [
            'label' => 'تگ', 'index' => true, 'paginated' => true,
            'title' => '{name} | {brand}',
            'description' => 'محصولات و مقالات مرتبط با {name} در {brand}.',
        ],
    ];

    const DEFAULT_IMAGE = 'js/images/og-headlight.jpg';

    /**
     * Head tags of a model page (product, category, blog, tag) from the model's own row in metatags.
     * Called with a page key and no model it renders that page of PAGES. $options as in page().
     */
    public static function metaTag($model_type, $model_id = 0, $model = [], array $options = [])
    {
        if(! $model)
            return self::page($model_type, [], $options);

        $defaults = self::MODELS[$model_type] ?? ['title' => '{name} | {brand}', 'description' => '', 'index' => true];
        return self::build($defaults, $model->metaTag, ['name' => $model->seoName()], $options + ['image' => self::modelImage($model)]);
    }

    /**
     * Head tags of a page in PAGES, from its row in metatags (model_id = 0). $options: `canonical`
     * replaces the current URL as the default canonical, `noindex` keeps the page out of search
     * engines whatever the panel says (e.g. filtered lists).
     */
    public static function page($key, array $vars = [], array $options = [])
    {
        $defaults = self::PAGES[$key] ?? ['title' => '{brand}', 'description' => '', 'index' => true];
        $metaTag = MetaTag::where('model_type', $key)->where('model_id', 0)->first();
        return self::build($defaults, $metaTag, $vars, $options);
    }

    /** Paths of the pages in PAGES that search engines may index (panel choice or default), for the sitemap. */
    public static function indexablePages()
    {
        $choices = MetaTag::where('model_id', 0)->whereIn('model_type', array_keys(self::PAGES))->pluck('no_index', 'model_type');
        return collect(self::PAGES)->filter(function($page, $key) use ($choices){
            $choice = $choices->get($key);
            return $page['path'] && strpos($page['path'], '?') === false && ($choice !== null ? (int) $choice === 1 : $page['index']);
        })->map(function($page){ return $page['path']; });
    }

    /**
     * Not cached: everything comes from the row and the model already loaded for the page, so edits
     * (in the panel or straight in the database) show at once.
     */
    private static function build(array $defaults, $metaTag, array $vars, array $options)
    {
        $replace = ['{brand}' => config('setting.brand.name')];
        foreach($vars as $name => $value)
            $replace['{'.$name.'}'] = (string) $value;
        $fill = function($text) use ($replace){ return trim(strtr((string) $text, $replace)); };

        $title = $fill(optional($metaTag)->title ?: $defaults['title']);
        $description = $fill(optional($metaTag)->description ?: $defaults['description']);

        $pageNumber = (int) request('page');
        if(! empty($defaults['paginated']) && $pageNumber > 1){
            $title .= ' - صفحه '.$pageNumber;
            $canonical = $options['canonical'] ?? url()->current().'?page='.$pageNumber;
        }
        else
            $canonical = optional($metaTag)->canonical ?: ($options['canonical'] ?? url()->current());

        // the column keeps the "index" choice: 1 = index, 0 = noindex, empty = the default
        $index = $metaTag && $metaTag->no_index !== null ? (int) $metaTag->no_index === 1 : $defaults['index'];
        if(! empty($options['noindex']))
            $index = false;

        $image = optional($metaTag)->image ? Helper::image($metaTag->image) : ($options['image'] ?? null);

        return (new static)->tags($title, $description, $canonical, $index ? 'index, follow' : 'noindex, follow',
            $defaults['type'] ?? 'website', $image ?: asset(self::DEFAULT_IMAGE));
    }

    /** The model's own picture as its share image, when it has one. */
    private static function modelImage($model)
    {
        $url = null;
        if($model instanceof Product)
            $url = optional(optional($model->files->first())->data)->url;
        elseif($model instanceof Category)
            $url = optional(optional($model->file)->data)->url;
        elseif($model instanceof Blog)
            $url = optional($model->file)->url;
        return $url ? Helper::image($url) : null;
    }

    private function tags($title, $description, $canonical, $robots, $type, $image)
    {
        $esc = function($value){ return e($value, false); };
        $result = '<meta charset="utf-8">
                <title>'.$esc($title).'</title>';
        if($description != '')
            $result .= '
                <meta name="description" content="'.$esc($description).'" />';
        $result .= '
                <link rel="canonical" href="'.$esc($canonical).'" />
                <meta name="robots" content="'.$robots.'" />
                <meta property="og:locale" content="fa_IR" />
                <meta property="og:site_name" content="'.$esc(config('setting.brand.name')).'" />
                <meta property="og:title" content="'.$esc($title).'" />';
        if($description != '')
            $result .= '
                <meta property="og:description" content="'.$esc($description).'" />';
        return $result.'
                <meta property="og:type" content="'.$type.'" />
                <meta property="og:url" content="'.$esc($canonical).'" />
                <meta property="og:image" content="'.$esc($image).'" />
                <meta name="twitter:card" content="summary_large_image" />';
    }
}
