<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    {!! \App\Libraries\Seo::page('Offers') !!}
    @include('part.head')
    <link rel="stylesheet" href="{{asset('css/listing-2026.css?v=hl2')}}">
</head>
<body class="mp-search-page mp-offers-page">
  @include('part.header')
<main class="mp-plp mp-search-results">
    <section class="mp-plp__hero mp-search-hero mp-offers-hero">
        <div class="mp-plp__hero-text">
            <span class="mp-search-hero__kicker"><i class="fas fa-bolt"></i>تخفیف‌های محدود</span>
            <h1 class="mp-plp__title">پیشنهادهای ویژه</h1>
        </div>
        <p class="mp-offers-hero__text">چراغ‌ها و قطعاتی که الان تخفیف دارند؛ زمان باقی‌مانده‌ی هر تخفیف روی کارت محصول نمایش داده می‌شود.</p>
    </section>

    @if($products->total() == 0)
        <section class="mp-empty mp-search-empty">
            <span class="mp-empty__icon"><i class="fas fa-tags"></i></span>
            <h2>فعلاً پیشنهاد ویژه‌ای فعال نیست</h2>
            <p>به‌زودی تخفیف‌های تازه اضافه می‌شوند.</p>
            <a href="{{asset('/')}}" class="mp-btn"><i class="fas fa-store"></i>مشاهده محصولات</a>
        </section>
    @else
        <section class="mp-search-section" id="search-products">
            <header class="mp-plp__toolbar">
                <h2 class="mp-plp__toolbar-title"><i class="fas fa-bolt"></i>محصولات تخفیف‌دار</h2>
                <span class="mp-cart__count">{{number_format($products->total())}} کالا</span>
            </header>
            <div class="mp-grid mp-grid--wide" data-infinite-list="products">
                @include('part.card', ['size' => 'col-xs-12 col-sm-4 col-lg-2', 'products' => $products])
            </div>
            <div class="mp-plp__paginate" id="paginate" data-infinite="products">
                {{$products->links('part.pagination')}}
            </div>
        </section>
    @endif
</main>

@include('part.footer')
</body>
</html>
