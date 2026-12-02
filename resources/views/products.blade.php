<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    {!! \App\Libraries\Seo::metaTag(get_class($category), $category->id, $category) !!}
    @include('part.head')
    <link rel="stylesheet" href="{{asset('css/listing-2026.css?v=hl1')}}">
    {!! $list_schema !!}
    {!! \App\Libraries\SchemaGenerator::breadCrumb($category) !!}
</head>
<body class="mp-plp-page">
    @include('part.header', ['model' => $category])
<?php
$has_sidebar = $category->child->count() > 0 || count($filters[0]) > 0;
$faqs = \App\Libraries\Helper::ShowFaq($category);
?>
<main class="mp-plp">
    <nav class="mp-plp__crumbs">@include('part.breadcrumb', ['model' => $category])</nav>

    {{-- ============ Category hero ============ --}}
    <section class="mp-plp__hero">
        <div class="mp-plp__hero-text">
            <h1 class="mp-plp__title">{{$category->title}}</h1>
            <span class="mp-plp__count"><i class="fas fa-box-open"></i>{{number_format($products->total())}} کالا</span>
            @if($category->seo_text != NULL AND $category->seo_text->summary != NULL)
                <div class="mp-plp__summary mp-collapsible" data-collapsible>
                    <div class="mp-collapsible__content">{!! $category->seo_text->summary !!}</div>
                    <button type="button" class="mp-collapsible__toggle" data-more="ادامه مطلب" data-less="بستن">ادامه مطلب</button>
                </div>
            @endif
        </div>
        @if($category->child->count() > 0)
            <div class="mp-plp__chips">
                @foreach($category->child as $child)
                    <a class="mp-chip" href="{{asset('products/'.$child->id.'/'.str_replace(' ','-', $child->title))}}">{{$child->title}}</a>
                @endforeach
            </div>
        @endif
    </section>

    <div class="mp-plp__layout {{$has_sidebar ? 'has-sidebar' : ''}}">
        @if($has_sidebar)
            @include('part.filter')
        @endif

        <div class="mp-plp__main">
            <div class="mp-plp__toolbar">
                <h2 class="mp-plp__toolbar-title"><i class="fas fa-th-large"></i>همه محصولات {{$category->title}}</h2>
                @if($has_sidebar)
                    <button type="button" class="mp-plp__filter-btn" onclick="show_side('product_side')">
                        <i class="fas fa-sliders-h"></i>فیلترها
                    </button>
                @endif
            </div>

            <div class="mp-grid" id="carts">
                @include('part.card', ['size' => 'col-xs-12 col-sm-4 col-lg-3', 'products' => $products])
            </div>
            @if($products->total() == 0)
                <div class="mp-empty">
                    <span class="mp-empty__icon"><i class="fas fa-box-open"></i></span>
                    <p>در حال حاضر محصولی در این دسته‌بندی موجود نیست.</p>
                    <a href="{{asset('/')}}" class="mp-btn">بازگشت به صفحه اصلی</a>
                </div>
            @endif
            <div class="mp-plp__paginate" id="paginate">
                {{$products->links('part.pagination')}}
            </div>
        </div>
    </div>

    {{-- ============ SEO text ============ --}}
    @if($category->seo_text != NULL AND ($category->seo_text->file_id != NULL OR $category->seo_text->text != NULL))
        <section class="mp-plp__about mp-collapsible" data-collapsible>
            <h2 class="mp-plp__section-title">درباره {{$category->title}}</h2>
            <div class="mp-collapsible__content mp-prose">
                @if($category->seo_text->file_id != NULL)
                    <img class="img-responsive banner" src="{{\App\Libraries\Helper::image($category->seo_text->file->url)}}" alt="{{$category->title}}">
                @endif
                @if($category->seo_text->text != NULL)
                    {!! $category->seo_text->text !!}
                @endif
            </div>
            <button type="button" class="mp-collapsible__toggle" data-more="مشاهده بیشتر" data-less="بستن">مشاهده بیشتر</button>
        </section>
    @endif

    {{-- ============ FAQ ============ --}}
    @if(sizeof($faqs) > 0)
        <section class="mp-plp__faq">
            <h2 class="mp-plp__section-title">پرسش و پاسخ</h2>
            <div class="mp-faq" id="accordion">
                <?php
                $i = 0;
                ?>
                @foreach($faqs as $faq)
                    <details class="mp-faq__item" {{$i == 0 ? 'open' : ''}}>
                        <summary class="mp-faq__q">{{$faq['question']}}</summary>
                        <div class="mp-faq__a"><p>{!! $faq['answer'] !!}</p></div>
                    </details>
                        <?php
                        $i+=1;
                        ?>
                @endforeach
            </div>
        </section>
    @endif
</main>

  @include('part.footer')
<script src="{{asset('js/filter.js')}}"></script>
<script>
    // "read more" toggles for the category text blocks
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
<script>
(function () {
    function pad(n) { return n < 10 ? '0' + n : n; }

    function updateCountdown(el) {
        var expire = parseInt(el.getAttribute('data-expire'), 10) * 1000;
        var now = Date.now();
        var diff = expire - now;

        if (diff <= 0) {
            el.style.display = 'none';
            return false;
        }

        var days  = Math.floor(diff / 86400000);
        var hours = Math.floor((diff % 86400000) / 3600000);
        var mins  = Math.floor((diff % 3600000) / 60000);
        var secs  = Math.floor((diff % 60000) / 1000);

        el.querySelector('.cd-days').textContent  = pad(days);
        el.querySelector('.cd-hours').textContent = pad(hours);
        el.querySelector('.cd-mins').textContent  = pad(mins);
        el.querySelector('.cd-secs').textContent  = pad(secs);
        return true;
    }

    function initCountdowns() {
        var els = document.querySelectorAll('.discount-countdown');
        if (!els.length) return;

        els.forEach(function (el) { updateCountdown(el); });

        setInterval(function () {
            els.forEach(function (el) { updateCountdown(el); });
        }, 1000);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initCountdowns);
    } else {
        initCountdowns();
    }
})();
</script>
</body>
</html>
