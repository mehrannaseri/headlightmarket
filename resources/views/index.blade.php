@php use App\Models\Blog; @endphp
    <!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    {!! \App\Libraries\Seo::page('Home') !!}
    {!! \App\Libraries\SchemaGenerator::organization() !!}
    {!! \App\Libraries\SchemaGenerator::website() !!}
    @include('part.head')
    <link rel="stylesheet" href="{{asset('css/swiper-bundle.min.css')}}"/>
    <link rel="stylesheet" href="{{asset('css/home-2026.css?v=hl23')}}">
</head>
<body class="mp-home-page">
@include('part.header')

<main class="mp-home">

    @include('part.home.hero')

    {{-- ============ Perks: a strip overlapping the bottom edge of the hero ============ --}}
    <section class="mp-perks" aria-label="مزایای خرید">
        <div class="mp-perk">
            <span class="mp-perk__icon"><i class="fas fa-shipping-fast"></i></span>
            <div><strong>ارسال سریع و ایمن</strong><small>بسته‌بندی ضدضربه به سراسر کشور</small></div>
        </div>
        <div class="mp-perk">
            <span class="mp-perk__icon"><i class="fas fa-certificate"></i></span>
            <div><strong>ضمانت اصالت کالا</strong><small>قطعات اورجینال و درجه‌یک</small></div>
        </div>
        <div class="mp-perk">
            <span class="mp-perk__icon"><i class="fas fa-car"></i></span>
            <div><strong>تضمین سازگاری</strong><small>متناسب با مدل خودروی شما</small></div>
        </div>
        <div class="mp-perk">
            <span class="mp-perk__icon"><i class="fas fa-headset"></i></span>
            <div><strong>مشاوره تخصصی</strong><small>قبل و بعد از خرید کنارتان هستیم</small></div>
        </div>
    </section>

    {{-- ============ Categories: right under the perks (as on Moboplus) ============ --}}
    @include('part.home.categories')

    {{-- ============ Special offers (running discounts) ============ --}}
    @include('part.home.offers')

    {{-- ============ Top banners ============ --}}
    @if(sizeof($top_banners) == 3)
        <section class="mp-banners mp-banners--3 hidden-xs" data-reveal>
            @foreach($top_banners as $t_banner)
                <a class="mp-banner" href="{{\App\Libraries\Helper::morphLink($t_banner->file->model)}}">
                    <img src="{{\App\Libraries\Helper::image($t_banner->file->url)}}"
                         alt="{{$t_banner->alternate}}" loading="lazy">
                </a>
            @endforeach
        </section>
    @endif

    {{-- ============ Middle banners (bento) ============ --}}
    @if( sizeof($middle_banners['right']) == 2 AND sizeof($middle_banners['center']) == 1 AND sizeof($middle_banners['left']) == 2)
        <section class="mp-bento hidden-xs" data-reveal>
            <div class="mp-bento__col">
                @foreach($middle_banners['right'] as $t_banner)
                    <a class="mp-banner" href="{{\App\Libraries\Helper::morphLink($t_banner->file->model)}}">
                        <img src="{{\App\Libraries\Helper::image($t_banner->file->url)}}"
                             alt="{{$t_banner->alternate}}" loading="lazy">
                    </a>
                @endforeach
            </div>
            <div class="mp-bento__col">
                <a class="mp-banner mp-banner--tall" href="{{\App\Libraries\Helper::morphLink($middle_banners['center'][0]->file->model)}}">
                    <img src="{{\App\Libraries\Helper::image($middle_banners['center'][0]->file->url)}}"
                         alt="{{$middle_banners['center'][0]->alternate}}" loading="lazy">
                </a>
            </div>
            <div class="mp-bento__col">
                @foreach($middle_banners['left'] as $t_banner)
                    <a class="mp-banner" href="{{\App\Libraries\Helper::morphLink($t_banner->file->model)}}">
                        <img src="{{\App\Libraries\Helper::image($t_banner->file->url)}}"
                             alt="{{$t_banner->alternate}}" loading="lazy">
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ============ Dynamic sections ============ --}}
    @foreach($sections as $section)
            <?php
            $content = $section->contents->pluck('content');
            $is_blog = $section->contents[0]->content_type == get_class(new Blog());
            ?>
        <section class="mp-section {{$is_blog ? 'mp-section--blog' : 'mp-section--products'}} {{(! $is_blog AND $loop->first) ? 'mp-section--featured' : ''}}" data-reveal>
            <header class="mp-section__head">
                <h2 class="mp-section__title">
                    @if(! $is_blog AND $loop->first)
                        <span class="mp-section__spark"><i class="fas fa-bolt"></i></span>
                    @endif
                    {{$section->title}}
                </h2>
                <div class="mp-section__nav">
                    <button type="button" class="mp-nav-btn mp-nav-prev" aria-label="قبلی"><i class="fas fa-chevron-right"></i></button>
                    <button type="button" class="mp-nav-btn mp-nav-next" aria-label="بعدی"><i class="fas fa-chevron-left"></i></button>
                </div>
            </header>

            @if($is_blog)
                {{-- part.blog renders grid columns; the script below turns each one into a slide --}}
                <div class="swiper mp-swiper blog-swiper">
                    <div class="swiper-wrapper mp-blog-grid">
                        @include('part.blog', ['data' => $content, 'width' => 409, 'height' => 230, 'heading' => 'h3'])
                    </div>
                </div>
            @else
                <div class="swiper mp-swiper product-swiper">
                    <div class="swiper-wrapper">
                        @foreach($content as $product)
                            <div class="swiper-slide">
                                @include('part.product-card', ['product' => $product])
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>
        {{-- the guide band goes after the second section, so it doesn't sit right under the dark featured one --}}
        @if($loop->iteration == min(2, $loop->count))
            @include('part.home.guide')
        @endif
    @endforeach
    @if($sections->isEmpty())
        @include('part.home.guide')
    @endif

    @include('part.home.brands')

    @include('part.home.consult')

    {{-- ============ Bottom banners ============ --}}
    @if(sizeof($bottom_banners) == 2)
        <section class="mp-banners mp-banners--2 hidden-xs" data-reveal>
            @foreach($bottom_banners as $b_banners)
                <a class="mp-banner" href="{{\App\Libraries\Helper::morphLink($b_banners->file->model)}}">
                    <img src="{{\App\Libraries\Helper::image($b_banners->file->url)}}"
                         alt="{{$b_banners->alternate}}" loading="lazy">
                </a>
            @endforeach
        </section>
    @endif
</main>

@include('part.footer')
<script src="{{asset('js/swiper-bundle.min.js')}}"></script>
<script>
    // Hero slider: the shop intro, then the panel slides. On a desktop all slides are as tall as the intro, so nothing
    // below moves; on narrower screens the intro is much taller than a banner, so each slide takes its own height.
    (function () {
        var el = document.querySelector('[data-hl-hero]');
        if (!el || el.querySelectorAll('.swiper-slide').length < 2) return;
        var wide = window.matchMedia('(min-width: 992px)');
        var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var swiper = null;

        function start() {
            if (swiper) swiper.destroy(true, true);
            swiper = new Swiper(el, {
                rtl: true,
                rewind: true,
                speed: 700,
                grabCursor: true,
                autoHeight: !wide.matches,
                autoplay: still ? false : {delay: 5000, disableOnInteraction: false},
                pagination: {el: el.parentNode.querySelector('.hl-hero__dots'), clickable: true}
            });
        }
        start();
        wide.addEventListener ? wide.addEventListener('change', start) : wide.addListener(start);

        // rotate only while the hero is on screen
        if (!still && 'IntersectionObserver' in window) {
            new IntersectionObserver(function (entries) {
                entries[0].isIntersecting ? swiper.autoplay.start() : swiper.autoplay.stop();
            }).observe(el);
        }
        // the banners are lazy; fetch them once the page is done, before they slide in
        window.addEventListener('load', function () {
            el.querySelectorAll('.hl-hero__banner img').forEach(function (img) { img.loading = 'eager'; });
        });
    })();

    // The rows below show whole items only (none cut at the edge): as many as fit the row's own width, and a drag
    // always stops on a whole item.

    // Categories: round tiles, more behind the arrows; spread out (no arrows) when they all fit
    document.querySelectorAll('.hl-cats').forEach(function (section) {
        new Swiper(section.querySelector('.hl-cats__swiper'), {
            rtl: true,
            slidesPerView: 4,
            spaceBetween: 6,
            slidesPerGroup: 2,
            watchOverflow: true,
            grabCursor: true,
            navigation: {
                nextEl: section.querySelector('.hl-cats__nav--next'),
                prevEl: section.querySelector('.hl-cats__nav--prev'),
                disabledClass: 'is-disabled'
            },
            breakpointsBase: 'container',
            breakpoints: {
                520:  {slidesPerView: 5, spaceBetween: 10},
                640:  {slidesPerView: 6, spaceBetween: 12, slidesPerGroup: 3},
                760:  {slidesPerView: 7, spaceBetween: 12, slidesPerGroup: 3},
                880:  {slidesPerView: 8, spaceBetween: 12, slidesPerGroup: 3},
                1000: {slidesPerView: 9, spaceBetween: 12, slidesPerGroup: 3},
                1100: {slidesPerView: 10, spaceBetween: 12, slidesPerGroup: 3}
            },
            on: {
                init: function (sw) { sw.el.classList.toggle('is-locked', sw.isLocked); },
                lock: function (sw) { sw.el.classList.add('is-locked'); },
                unlock: function (sw) { sw.el.classList.remove('is-locked'); }
            }
        });
    });

    // Product (and blog) sections: 2 cards on a phone up to 5 in a wide row (4 for posts)
    document.querySelectorAll('.mp-section .mp-swiper').forEach(function (el) {
        var section = el.closest('.mp-section');
        var posts = section.classList.contains('mp-section--blog');
        var wrapper = el.querySelector('.swiper-wrapper');
        Array.prototype.forEach.call(wrapper.children, function (child) {
            if (!child.classList.contains('swiper-slide')) child.className = 'swiper-slide';
        });
        new Swiper(el, {
            rtl: true,
            slidesPerView: 2,
            spaceBetween: 10,
            watchOverflow: true,
            grabCursor: true,
            navigation: {
                nextEl: section.querySelector('.mp-nav-next'),
                prevEl: section.querySelector('.mp-nav-prev'),
                disabledClass: 'is-disabled'
            },
            breakpointsBase: 'container',
            breakpoints: {
                540:  { slidesPerView: 3, spaceBetween: 14 },
                760:  { slidesPerView: 4, spaceBetween: 18 },
                1100: { slidesPerView: posts ? 4 : 5, spaceBetween: 18 }
            }
        });
    });
</script>
</body>
</html>
