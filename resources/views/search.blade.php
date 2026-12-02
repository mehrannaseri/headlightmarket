<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <title>جستجوی «{{request('q')}}» | {{config('setting.brand.name')}}</title>
    <meta name="description" content="نتایج جستجوی «{{request('q')}}» در محصولات و مقالات فروشگاه اینترنتی {{config('setting.brand.name')}}.">
    <meta name="robots" content="noindex, follow">
    @include('part.head')
    <link rel="stylesheet" href="{{asset('css/listing-2026.css?v=hl1')}}">
    <link rel="stylesheet" href="{{asset('css/blog-2026.css?v=hl1')}}">
</head>
<body class="mp-search-page">
  @include('part.header')
<?php
$query = trim((string) request('q'));
$product_total = $products->total();
$blog_total = $blogs->total();
?>
<main class="mp-plp mp-search-results">
    {{-- ============ Search header ============ --}}
    <section class="mp-plp__hero mp-search-hero">
        <div class="mp-plp__hero-text">
            <span class="mp-search-hero__kicker"><i class="fas fa-search"></i>نتایج جستجو برای</span>
            <h1 class="mp-plp__title">«{{$query}}»</h1>
        </div>
        <form action="{{route('search')}}" class="mp-search mp-search-hero__form" role="search">
            <i class="fas fa-search mp-search__icon"></i>
            <input name="q" type="search" value="{{$query}}" placeholder="جستجوی دوباره…" aria-label="جستجو" autocomplete="off">
            <button type="submit">جستجو</button>
        </form>
        <div class="mp-search-hero__jump">
            <a class="mp-chip" href="#search-products"><i class="fas fa-box"></i>محصولات <b>{{number_format($product_total)}}</b></a>
            <a class="mp-chip" href="#search-blogs"><i class="far fa-newspaper"></i>مقالات <b>{{number_format($blog_total)}}</b></a>
        </div>
    </section>

    @if($product_total == 0 && $blog_total == 0)
        {{-- ============ No results at all ============ --}}
        <section class="mp-empty mp-search-empty">
            <span class="mp-empty__icon"><i class="fas fa-search-minus"></i></span>
            <h2>نتیجه‌ای برای «{{$query}}» پیدا نشد</h2>
            <ul class="mp-search-empty__tips">
                <li><i class="fas fa-check"></i>املای کلمه را بررسی کنید</li>
                <li><i class="fas fa-check"></i>از کلمات کلی‌تر یا کوتاه‌تر استفاده کنید (مثلا «چراغ جلو 206» به جای نام کامل قطعه)</li>
                <li><i class="fas fa-check"></i>نام برند یا مدل را به انگلیسی هم امتحان کنید</li>
            </ul>
            <a href="{{asset('/')}}" class="mp-btn"><i class="fas fa-store"></i>مشاهده همه محصولات</a>
        </section>
    @else
        {{-- ============ Products ============ --}}
        <section class="mp-search-section" id="search-products">
            <header class="mp-plp__toolbar">
                <h2 class="mp-plp__toolbar-title"><i class="fas fa-box"></i>نتیجه جستجو «{{$query}}» در محصولات</h2>
                <span class="mp-cart__count">{{number_format($product_total)}} کالا</span>
            </header>
            @if($product_total > 0)
                <div class="mp-grid mp-grid--wide">
                    @include('part.card', ['size' => 'col-xs-12 col-sm-4 col-lg-2', 'products' => $products])
                </div>
                <div class="mp-plp__paginate" id="paginate">
                    {{$products->appends(['products' => $products->currentPage()])->links('part.pagination')}}
                </div>
            @else
                <p class="mp-search-none"><i class="fas fa-box-open"></i>محصولی با این عبارت پیدا نشد.</p>
            @endif
        </section>

        {{-- ============ Blogs ============ --}}
        <section class="mp-search-section" id="search-blogs">
            <header class="mp-plp__toolbar">
                <h2 class="mp-plp__toolbar-title"><i class="far fa-newspaper"></i>نتیجه جستجو «{{$query}}» در مقالات</h2>
                <span class="mp-cart__count">{{number_format($blog_total)}} مقاله</span>
            </header>
            @if($blog_total > 0)
                <div class="mp-post-grid mp-post-grid--3">
                    @include('part.blog', ['data' => $blogs, 'width' => 409, 'height' => 230, 'heading' => 'h3'])
                </div>
                <div class="mp-plp__paginate">
                    {{$blogs->appends(['blogs' => $blogs->currentPage()])->links('part.pagination')}}
                </div>
            @else
                <p class="mp-search-none"><i class="far fa-newspaper"></i>مقاله‌ای با این عبارت پیدا نشد.</p>
            @endif
        </section>
    @endif
</main>

@include('part.footer')
</body>
</html>
