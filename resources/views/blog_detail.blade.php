<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    {!! \App\Libraries\Seo::metaTag(get_class($blog), $blog->id, $blog) !!}
    @include('part.head')
    <link rel="stylesheet" href="{{asset('css/listing-2026.css?v=hl2')}}">
    <link rel="stylesheet" href="{{asset('css/pdp-2026.css?v=hl8')}}">
    <link rel="stylesheet" href="{{asset('css/blog-2026.css?v=hl1')}}">
    {!! $blog_schema !!}
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => config('setting.brand.name'), 'item' => url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'مقالات', 'item' => url('blog')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $blog->title, 'item' => url()->current()],
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
</head>
<body class="mp-blog-page">
@include('part.header', ['model' => $blog])
<?php
$plain = trim(preg_replace('/\s+/u', ' ', strip_tags($blog->detail)));
$words = $plain === '' ? 0 : count(explode(' ', $plain));
$read_minutes = max(1, (int) ceil($words / 200));
$faqs = \App\Libraries\Helper::ShowFaq($blog);
?>
{!! \App\Libraries\SchemaGenerator::faq($faqs) !!}
<main class="mp-blog mp-article-page">
    <nav class="mp-plp__crumbs">
        <ul class="breadcrumb">
            <li><a href="{{asset('/')}}">{{config('setting.brand.name')}}</a></li>
            <li><a href="{{asset('blog')}}">مقالات</a></li>
            <li><a href="{{url()->current()}}">{{\Illuminate\Support\Str::limit($blog->title, 60)}}</a></li>
        </ul>
    </nav>

    <div class="mp-blog__layout">
        <article class="mp-article">
            <header class="mp-article__head">
                <h1 class="mp-article__title product_detail_title">{{$blog->title}}</h1>
                <div class="mp-article__meta single_blog_detail">
                    @if($blog->publication_at)<span><i class="far fa-calendar"></i>{{explode(' ', $blog->publication_at)[0]}}</span>@endif
                    <span><i class="far fa-clock"></i>زمان مطالعه {{$read_minutes}} دقیقه</span>
                    <span><i class="far fa-comment"></i>{{sizeof($blog->active_comments)}} دیدگاه</span>
                </div>
            </header>
            @if(optional($blog->file)->url)
                <figure class="mp-article__cover">
                    <img alt="{{$blog->title}}" src="{{\App\Libraries\Helper::image(optional($blog->file)->url)}}">
                </figure>
            @endif

            <div class="mp-article__body mp-prose blog_font">
                <?php
                $toc = new \App\Libraries\Toc($blog->detail);
                echo $toc->getPostWithToc();
                ?>
            </div>

            @if(sizeof($blog->tags) > 0)
                <div class="mp-article__tags">
                    <span class="mp-article__tags-label"><i class="fas fa-tags"></i>برچسب ها</span>
                    @foreach($blog->tags as $tag)
                        <a class="tag_item mp-tag" rel="tag" href="{{\App\Libraries\Helper::link($tag, 1)}}"># {{$tag->title}}</a>
                    @endforeach
                </div>
            @endif

            <div class="mp-article__share share">
                <span><i class="fas fa-share-alt"></i>این مقاله را به اشتراک بگذارید</span>
                <div class="mp-pdp__share">
                    <a target="_blank" rel="nofollow" title="تلگرام" href="https://telegram.me/share/url?url={{url()->current()}}&text={{$blog->title}}" class="telegram"><i class="fab fa-telegram-plane"></i></a>
                    <a target="_blank" rel="nofollow" title="واتس آپ" href="https://wa.me?text={{url()->current()}}" class="whatsapp"><i class="fab fa-whatsapp"></i></a>
                    <a target="_blank" rel="nofollow" title="توییتر" href="http://twitter.com/share?url={{url()->current()}}&text={{$blog->title}}" class="twitter"><i class="fab fa-twitter"></i></a>
                    <a target="_blank" rel="nofollow" title="لینکدین" href="http://www.linkedin.com/shareArticle?mini=true&url={{url()->current()}}&title={{$blog->title}}" class="linkedin"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </article>

        <aside class="mp-blog__side">
            @if(count($last_blogs) > 0)
                <section class="mp-side-card mp-side-card--sticky">
                    <h2 class="mp-side-card__title"><i class="far fa-newspaper"></i>آخرین مقالات</h2>
                    <div class="mp-post-mini-list">
                        @include('part.small_blog', ['blogs' => $last_blogs, 'width' => 0, 'height' => 0])
                    </div>
                    <a href="{{asset('blog')}}" class="mp-btn mp-btn--ghost mp-btn--block">همه مقالات</a>
                </section>
            @endif
        </aside>
    </div>

    @if(sizeof($faqs) > 0)
        <section class="mp-block mp-article__section">
            <h2 class="mp-plp__section-title">پرسش و پاسخ</h2>
            <div class="mp-faq" id="accordion">
                @foreach($faqs as $i => $faq)
                    <details class="mp-faq__item" {{$i == 0 ? 'open' : ''}}>
                        <summary class="mp-faq__q">{{$faq['question']}}</summary>
                        <div class="mp-faq__a"><p>{!! $faq['answer'] !!}</p></div>
                    </details>
                @endforeach
            </div>
        </section>
    @endif

    <section class="mp-block mp-qa mp-article__section">
        <h2 class="mp-plp__section-title">دیدگاه‌ها <small>({{sizeof($blog->active_comments)}})</small></h2>
        @if(sizeof($blog->active_comments) > 0)
            <div class="blog_comment">
                @include('part.comment', ['comments' => $blog->active_comments])
            </div>
        @else
            <p class="mp-block__empty"><i class="far fa-comments"></i>اولین نفری باشید که درباره این مقاله نظر می‌دهد.</p>
        @endif
        @include('part.add_comment', ['model' => get_class($blog), 'model_id' => $blog->id])
    </section>
</main>
@include('part.footer')
<script src="{{asset('js/comment.js')}}"></script>
</body>
</html>
