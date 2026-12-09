@php use App\Models\Blog; @endphp
    <!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    {!! \App\Libraries\Seo::metaTag('Home') !!}
    {!! \App\Libraries\SchemaGenerator::organization() !!}
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => config('setting.brand.name'),
        'url' => url('/'),
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => route('search').'?q={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    @include('part.head')
    <link rel="stylesheet" href="{{asset('css/swiper-bundle.min.css')}}"/>
    <link rel="stylesheet" href="{{asset('css/home-2026.css?v=hl5')}}">
</head>
<body class="mp-home-page">
@include('part.header')

<main class="mp-home">

    @include('part.home.hero')

    {{-- the vehicle finder card overlaps the bottom edge of the hero --}}
    <div class="hl-home-finder">
        @include('part.home.finder')
    </div>

    {{-- ============ Perks ============ --}}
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

    {{-- ============ Special offers (running discounts) ============ --}}
    @include('part.home.offers')

    {{-- ============ Categories ============ --}}
    @include('part.home.categories')

    {{-- ============ Promo slider (admin banners) ============ --}}
    @if(sizeof($sliders))
    <section class="mp-hero" data-reveal>
        <div id="myCarousel" class="carousel slide mp-hero__slider" data-ride="carousel" data-interval="false">
            <ol class="carousel-indicators">
                <?php
                $i = 0;
                ?>
                @foreach($sliders as $slide)
                    <li data-target="#myCarousel" data-slide-to="{{$i}}" class="{{$i == 0 ? 'active' : ''}}"></li>
                        <?php
                        $i++;
                        ?>
                @endforeach
            </ol>
            <div class="carousel-inner">
                <?php
                $i = 0;
                ?>
                @foreach($sliders as $slide)
                    <div class="item {{$i == 0 ? 'active' : ''}}">
                        <a href="{{\App\Libraries\Helper::morphLink($slide->file->model)}}">
                            <img src="{{\App\Libraries\Helper::image($slide->file->url)}}"
                                 alt="{{$slide->alternate}}" width="1920" height="580" loading="lazy"></a>
                    </div>
                        <?php
                        $i++;
                        ?>
                @endforeach
            </div>
            @if(sizeof($sliders) > 1)
                <a class="left carousel-control mp-hero__ctrl" href="#myCarousel" data-slide="prev">
                    <span class="fas fa-chevron-left"></span>
                    <span class="sr-only">قبلی</span>
                </a>
                <a class="right carousel-control mp-hero__ctrl" href="#myCarousel" data-slide="next">
                    <span class="fas fa-chevron-right"></span>
                    <span class="sr-only">بعدی</span>
                </a>
            @endif
        </div>
    </section>
    @endif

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
    // Hero auto-rotation. Bootstrap JS is only injected by lazy.min.js after window "load"
    // (which third-party scripts can delay a lot), so the hero runs its own timer:
    // it uses Bootstrap's slide animation once available, and a simple fade before that.
    (function () {
        var hero = document.getElementById('myCarousel');
        if (!hero) return;
        var items = hero.querySelectorAll('.carousel-inner > .item');
        var dots = hero.querySelectorAll('.carousel-indicators > li');
        if (items.length < 2) return;
        var INTERVAL = 5000, hovering = false, timer = null;

        function bs() { return window.jQuery && jQuery.fn.carousel; }
        function current() {
            for (var i = 0; i < items.length; i++) if (items[i].classList.contains('active')) return i;
            return 0;
        }
        function go(dir) {
            if (bs()) { hero.classList.remove('mp-hero--fade'); jQuery(hero).carousel(dir); return; }
            var from = current();
            var to = (from + (dir === 'prev' ? -1 : 1) + items.length) % items.length;
            hero.classList.add('mp-hero--fade');
            items[from].classList.remove('active');
            items[to].classList.add('active');
            if (dots[from]) dots[from].classList.remove('active');
            if (dots[to]) dots[to].classList.add('active');
        }
        function restart() {
            clearInterval(timer);
            timer = setInterval(function () {
                if (!hovering && !document.hidden) go('next');
            }, INTERVAL);
        }

        hero.addEventListener('mouseenter', function () { hovering = true; });
        hero.addEventListener('mouseleave', function () { hovering = false; });
        // manual navigation resets the countdown
        hero.addEventListener('click', function (e) {
            if (e.target.closest('[data-slide], [data-slide-to]')) restart();
        });

        // touch swipe
        var startX = null;
        hero.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, {passive: true});
        hero.addEventListener('touchend', function (e) {
            if (startX === null) return;
            var dx = e.changedTouches[0].clientX - startX;
            if (Math.abs(dx) > 40) { go(dx > 0 ? 'prev' : 'next'); restart(); }
            startX = null;
        }, {passive: true});

        restart();
    })();

    // Every home section is a slider: 4.5 cards on desktop, 2.5 on mobile.
    document.querySelectorAll('.mp-section .mp-swiper').forEach(function (el) {
        var section = el.closest('.mp-section');
        var wrapper = el.querySelector('.swiper-wrapper');
        Array.prototype.forEach.call(wrapper.children, function (child) {
            if (!child.classList.contains('swiper-slide')) child.className = 'swiper-slide';
        });
        new Swiper(el, {
            rtl: true,
            slidesPerView: 2.5,
            spaceBetween: 10,
            watchOverflow: true,
            grabCursor: true,
            navigation: {
                nextEl: section.querySelector('.mp-nav-next'),
                prevEl: section.querySelector('.mp-nav-prev'),
                disabledClass: 'is-disabled'
            },
            breakpoints: {
                768:  { slidesPerView: 3.5, spaceBetween: 14 },
                1024: { slidesPerView: 4.5, spaceBetween: 18 }
            }
        });
    });
</script>
</body>
</html>
