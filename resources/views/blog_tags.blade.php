<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    {!! \App\Libraries\Seo::metaTag(get_class($tag), $tag->id, $tag) !!}
    <meta charset="utf-8">
    @include('part.head')
    <link rel="stylesheet" href="{{asset('css/listing-2026.css?v=hl2')}}">
    <link rel="stylesheet" href="{{asset('css/pdp-2026.css?v=hl8')}}">
    <link rel="stylesheet" href="{{asset('css/blog-2026.css?v=hl1')}}">
</head>
<body class="mp-blog-page">
    @include('part.header', ['model' => $tag])
<?php
$faqs = \App\Libraries\Helper::ShowFaq($tag);
$tag_products_link = \App\Libraries\Helper::link($tag);
?>
{!! \App\Libraries\SchemaGenerator::faq($faqs) !!}
<main class="mp-blog mp-blog-tag">
    <nav class="mp-plp__crumbs">
        <ul class="breadcrumb">
            <li><a href="{{asset('/')}}">{{config('setting.brand.name')}}</a></li>
            <li><a href="{{asset('blog')}}">مقالات</a></li>
            <li><a href="{{url()->current()}}">{{$tag->title}}</a></li>
        </ul>
    </nav>

    <section class="mp-blog-hero mp-blog-hero--tag">
        <span class="mp-blog-hero__icon"><i class="fas fa-hashtag"></i></span>
        <div class="mp-blog-hero__text">
            <span class="mp-blog-hero__kicker">مقالات با برچسب</span>
            <h1>{{$tag->title}}</h1>
            <span class="mp-plp__count"><i class="far fa-newspaper"></i>{{number_format($blogs->total())}} مقاله</span>
            @if($tag->seo_text != NULL AND $tag->seo_text->summary != NULL)
                <div class="mp-plp__summary mp-collapsible" data-collapsible>
                    <div class="mp-collapsible__content">{!! $tag->seo_text->summary !!}</div>
                    <button type="button" class="mp-collapsible__toggle" data-more="ادامه مطلب" data-less="بستن">ادامه مطلب</button>
                </div>
            @endif
        </div>
    </section>

    <div class="mp-blog__layout">
        <div class="mp-blog__main">
            @if($blogs->count() == 0)
                <div class="mp-empty">
                    <span class="mp-empty__icon"><i class="far fa-newspaper"></i></span>
                    <p>هنوز مقاله‌ای با این برچسب منتشر نشده است.</p>
                    <a href="{{asset('blog')}}" class="mp-btn">مشاهده همه مقالات</a>
                </div>
            @else
                <div class="mp-post-grid" data-infinite-list="blogs">
                    @include('part.blog', ['data' => $blogs, 'width' => 299, 'height' => 168])
                </div>
            @endif
            <div class="mp-plp__paginate" data-infinite="blogs">
                {{$blogs->links('part.pagination')}}
            </div>
        </div>

        <aside class="mp-blog__side">
            @if(count($products) > 0)
                <section class="mp-side-card mp-side-card--sticky">
                    <h2 class="mp-side-card__title"><i class="fas fa-shopping-bag"></i>محصولات مرتبط</h2>
                    <div class="mp-side-products">
                        @foreach($products as $product)
                            <a class="mp-side-product {{$product->quantity == 0 ? 'is-out' : ''}}" href="{{\App\Libraries\Helper::link($product)}}">
                                <span class="mp-side-product__img">
                                    <img src="{{\App\Libraries\Helper::image(@$product->file->data->url)}}" alt="{{$product->name}}" loading="lazy">
                                </span>
                                <span class="mp-side-product__body">
                                    <span class="mp-side-product__name">{{$product->name}}</span>
                                    <span class="mp-card__price">
                                        @if($product->quantity == 0)
                                            <span class="mp-card__na">ناموجود</span>
                                        @else
                                            @include('part.price', ['product' => $product])
                                        @endif
                                    </span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                    @if($tag_products_link)
                        <a href="{{$tag_products_link}}" class="mp-btn mp-btn--ghost mp-btn--block">همه محصولات «{{$tag->title}}»</a>
                    @endif
                </section>
            @endif
            <section class="mp-side-card mp-side-card--promo">
                <span class="mp-side-card__promo-icon"><i class="fas fa-feather-alt"></i></span>
                <h2>مقالات بیشتر بخوانید</h2>
                <p>راهنمای خرید و نگهداری چراغ خودرو در مجله {{config('setting.brand.name')}}.</p>
                <a href="{{asset('blog')}}" class="mp-btn mp-btn--block">همه مقالات</a>
            </section>
        </aside>
    </div>

    @if(sizeof($faqs) > 0)
        <section class="mp-block mp-article__section">
            <h2 class="mp-plp__section-title">پرسش و پاسخ</h2>
            <div class="mp-faq" id="accordion">
                <?php $i = 0; ?>
                @foreach($faqs as $faq)
                    <details class="mp-faq__item" {{$i == 0 ? 'open' : ''}}>
                        <summary class="mp-faq__q">{{$faq['question']}}</summary>
                        <div class="mp-faq__a"><p>{!! $faq['answer'] !!}</p></div>
                    </details>
                    <?php $i += 1; ?>
                @endforeach
            </div>
        </section>
    @endif

    @if($tag->seo_text != NULL AND ($tag->seo_text->file_id != NULL OR $tag->seo_text->text != NULL))
        <section class="mp-plp__about mp-collapsible" data-collapsible>
            <h2 class="mp-plp__section-title">درباره {{$tag->title}}</h2>
            <div class="mp-collapsible__content mp-prose">
                @if($tag->seo_text->file_id != NULL)
                    <img class="img-responsive banner" src="{{\App\Libraries\Helper::image($tag->seo_text->file->url)}}" alt="{{$tag->title}}">
                @endif
                @if($tag->seo_text->text != NULL)
                    {!! $tag->seo_text->text !!}
                @endif
            </div>
            <button type="button" class="mp-collapsible__toggle" data-more="مشاهده بیشتر" data-less="بستن">مشاهده بیشتر</button>
        </section>
    @endif
</main>
    @include('part.footer')
    <script>
        // "read more" toggles for the tag text blocks
        document.querySelectorAll('[data-collapsible]').forEach(function (box) {
            var content = box.querySelector('.mp-collapsible__content');
            var btn = box.querySelector('.mp-collapsible__toggle');
            if (!content || !btn) return;
            if (content.scrollHeight <= content.clientHeight + 4) { box.classList.add('is-short'); return; }
            btn.addEventListener('click', function () {
                var open = box.classList.toggle('is-open');
                btn.textContent = open ? btn.getAttribute('data-less') : btn.getAttribute('data-more');
            });
        });
    </script>
</body>
</html>
