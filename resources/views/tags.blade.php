<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    {!! \App\Libraries\Seo::metaTag(get_class($tag), $tag->id, $tag) !!}
    @include('part.head')
    <link rel="stylesheet" href="{{asset('css/listing-2026.css?v=hl2')}}">
    <link rel="stylesheet" href="{{asset('css/blog-2026.css?v=hl1')}}">
</head>
<body class="mp-plp-page">
    @include('part.header', ['model' => $tag])
<?php
$faqs = \App\Libraries\Helper::ShowFaq($tag);
$other_tags = $tags->filter(function($t) use ($tag) { return $t->id != $tag->id; });
?>
{!! \App\Libraries\SchemaGenerator::faq($faqs) !!}
<main class="mp-plp mp-product-tag">
    <nav class="mp-plp__crumbs">
        <ul class="breadcrumb">
            <li><a href="{{asset('/')}}">{{config('setting.brand.name')}}</a></li>
            <li><a href="{{url()->current()}}">برچسب: {{$tag->title}}</a></li>
        </ul>
    </nav>

    {{-- ============ Tag hero ============ --}}
    <section class="mp-plp__hero mp-tag-hero">
        <span class="mp-tag-hero__icon"><i class="fas fa-hashtag"></i></span>
        <div class="mp-plp__hero-text">
            <span class="mp-tag-hero__kicker">محصولات با برچسب</span>
            <h1 class="mp-plp__title">{{$tag->title}}</h1>
            <span class="mp-plp__count"><i class="fas fa-box-open"></i>{{number_format($products->total())}} کالا</span>
            @if($tag->seo_text != NULL AND $tag->seo_text->summary != NULL)
                <div class="mp-plp__summary mp-collapsible" data-collapsible>
                    <div class="mp-collapsible__content">{!! $tag->seo_text->summary !!}</div>
                    <button type="button" class="mp-collapsible__toggle" data-more="ادامه مطلب" data-less="بستن">ادامه مطلب</button>
                </div>
            @endif
        </div>
    </section>

    <div class="mp-blog__layout mp-tag-layout">
        <div class="mp-plp__main">
            <div class="mp-plp__toolbar">
                <h2 class="mp-plp__toolbar-title"><i class="fas fa-th-large"></i>همه محصولات «{{$tag->title}}»</h2>
            </div>
            @if($products->total() == 0)
                <div class="mp-empty">
                    <span class="mp-empty__icon"><i class="fas fa-box-open"></i></span>
                    <p>در حال حاضر محصولی با این برچسب موجود نیست.</p>
                    <a href="{{asset('/')}}" class="mp-btn">بازگشت به صفحه اصلی</a>
                </div>
            @else
                <div class="mp-grid" id="carts" data-infinite-list="products">
                    @include('part.card', ['size' => 'col-xs-12 col-sm-4 col-lg-3', 'products' => $products])
                </div>
            @endif
            <div class="mp-plp__paginate" id="paginate" data-infinite="products">
                {{$products->links('part.pagination')}}
            </div>
        </div>

        <aside class="mp-blog__side">
            @if(sizeof($other_tags) > 0)
                <section class="mp-side-card">
                    <h2 class="mp-side-card__title"><i class="fas fa-tags"></i>تگ های دیگر</h2>
                    <div class="mp-tag-cloud">
                        @foreach($other_tags as $other_tag)
                            <a class="tag_item mp-tag" rel="tag" href="{{\App\Libraries\Helper::link($other_tag)}}"># {{$other_tag->title}}</a>
                        @endforeach
                    </div>
                </section>
            @endif
            @if(sizeof($blogs) > 0)
                <section class="mp-side-card mp-side-card--sticky">
                    <h2 class="mp-side-card__title"><i class="far fa-newspaper"></i>مقالات برگزیده</h2>
                    <div class="mp-post-mini-list">
                        @include('part.small_blog', ['blogs' => $blogs])
                    </div>
                </section>
            @endif
            <section class="mp-side-card mp-side-card--promo">
                <span class="mp-side-card__promo-icon"><i class="fas fa-shipping-fast"></i></span>
                <h2>ارسال سریع به سراسر کشور</h2>
                <p>ضمانت اصالت کالا، پرداخت امن اینترنتی و پشتیبانی ۷ روز هفته.</p>
                <a href="{{asset('/')}}" class="mp-btn mp-btn--block">مشاهده همه محصولات</a>
            </section>
        </aside>
    </div>

    {{-- ============ FAQ ============ --}}
    @if(sizeof($faqs) > 0)
        <section class="mp-plp__faq">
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

    {{-- ============ SEO text ============ --}}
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
