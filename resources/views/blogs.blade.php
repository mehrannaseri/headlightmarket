<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    {!! \App\Libraries\Seo::page('Blog') !!}
    @include('part.head')
    <link rel="stylesheet" href="{{asset('css/listing-2026.css?v=hl2')}}">
    <link rel="stylesheet" href="{{asset('css/blog-2026.css?v=hl1')}}">
</head>
<body class="mp-blog-page">
    @include('part.header')
<?php
$featured = ($blogs->currentPage() == 1 && $blogs->count() > 0) ? $blogs->first() : null;
$rest = $featured ? $blogs->slice(1) : $blogs;
?>
<main class="mp-blog">
    <section class="mp-blog-hero">
        <span class="mp-blog-hero__icon"><i class="fas fa-feather-alt"></i></span>
        <div>
            <h1>مجله {{config('setting.brand.name')}}</h1>
            <p>راهنمای خرید چراغ و لامپ خودرو، مقایسه‌ی فناوری‌های روشنایی و نکات نصب و نگهداری</p>
        </div>
    </section>

    <div class="mp-blog__layout">
        <div class="mp-blog__main">
            @if($blogs->count() == 0)
                <div class="mp-empty">
                    <span class="mp-empty__icon"><i class="far fa-newspaper"></i></span>
                    <p>هنوز مقاله‌ای منتشر نشده است. به زودی با مطالب خواندنی برمی‌گردیم!</p>
                    <a href="{{asset('/')}}" class="mp-btn">بازگشت به فروشگاه</a>
                </div>
            @endif

            @if($featured)
                <a class="mp-post-featured" href="{{\App\Libraries\Helper::link($featured)}}">
                    <span class="mp-post-featured__media"><img alt="{{$featured->title}}" src="{{\App\Libraries\Helper::image(optional($featured->file)->url)}}"></span>
                    <span class="mp-post-featured__body">
                        <span class="mp-post-featured__badge"><i class="fas fa-star"></i>تازه‌ترین مقاله</span>
                        <h2>{{$featured->title}}</h2>
                        @if($featured->summary)
                            <p>{{\Illuminate\Support\Str::limit(strip_tags($featured->summary), 220)}}</p>
                        @endif
                        <span class="mp-post__meta">
                            @if($featured->publication_at)<span><i class="far fa-calendar"></i>{{explode(' ', $featured->publication_at)[0]}}</span>@endif
                            <span><i class="far fa-comment"></i>{{sizeof($featured->active_comments)}}</span>
                            <span class="mp-post__more">مطالعه مقاله<i class="fas fa-arrow-left"></i></span>
                        </span>
                    </span>
                </a>
            @endif

            @if($rest->count() > 0)
                <div class="mp-post-grid" data-infinite-list="blogs">
                    @include('part.blog', ['data' => $rest, 'width' => 299, 'height' => 168])
                </div>
            @endif

            <div class="mp-plp__paginate" data-infinite="blogs">
                {{$blogs->links('part.pagination')}}
            </div>
        </div>

        <aside class="mp-blog__side">
            @if(count($hits) > 0)
                <section class="mp-side-card">
                    <h2 class="mp-side-card__title"><i class="fas fa-fire"></i>پر بازدیدترین ها</h2>
                    <div class="mp-post-mini-list">
                        @include('part.small_blog', ['blogs' => $hits])
                    </div>
                </section>
            @endif
            @if(count($socials) > 0)
                <section class="mp-side-card">
                    <h2 class="mp-side-card__title"><i class="fas fa-share-alt"></i>ما را دنبال کنید</h2>
                    <ul class="mp-social">
                        @foreach($socials as $social)
                            <li><a href="{{$social->link}}" rel="nofollow noopener" target="_blank" aria-label="{{$social->name}}"><i class="fab fa-{{$social->name}}"></i></a></li>
                        @endforeach
                    </ul>
                </section>
            @endif
            <section class="mp-side-card mp-side-card--promo">
                <span class="mp-side-card__promo-icon"><i class="fas fa-headphones-alt"></i></span>
                <h2>دنبال چراغ خودرو هستید؟</h2>
                <p>جدیدترین چراغ‌ها، کاسه چراغ و لامپ‌های LED را با ضمانت اصالت ببینید.</p>
                <a href="{{asset('/')}}" class="mp-btn mp-btn--block">مشاهده محصولات</a>
            </section>
        </aside>
    </div>
</main>
    @include('part.footer')
</body>
</html>
