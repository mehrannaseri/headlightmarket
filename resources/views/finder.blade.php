<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <title>{{$title}} | {{config('setting.brand.name')}}</title>
    <meta name="description" content="خرید {{$title}} با ضمانت اصالت کالا و ارسال سریع از فروشگاه {{config('setting.brand.name')}}.">
    <meta name="robots" content="noindex, follow">
    @include('part.head')
    <link rel="stylesheet" href="{{asset('css/listing-2026.css?v=hl2')}}">
</head>
<body class="mp-search-page mp-finder-page">
  @include('part.header')
<?php
$product_total = $products->total();
$vehicle = $selectedModel ? $selectedModel->name : optional($selectedBrand)->name;
?>
<main class="mp-plp mp-search-results">
    {{-- ============ Finder header ============ --}}
    <section class="mp-plp__hero mp-search-hero">
        <div class="mp-plp__hero-text">
            <span class="mp-search-hero__kicker"><i class="fas fa-car-side"></i>{{$vehicle ? 'قطعات سازگار با '.$vehicle : 'جستجو بر اساس نوع قطعه'}}</span>
            <h1 class="mp-plp__title">{{$title}}</h1>
        </div>
        @include('part.home.finder', ['compact' => true])
    </section>

    @if($categoryChips->isNotEmpty())
        <nav class="hl-chips mp-finder-parts" aria-label="نوع قطعه">
            <a class="hl-chip {{$selectedCategory ? '' : 'is-active'}}" href="{{route('finder', ['brand' => optional($selectedBrand)->id, 'model' => optional($selectedModel)->id])}}">همه قطعات</a>
            @foreach($categoryChips as $chip)
                <a class="hl-chip {{optional($selectedCategory)->id == $chip->id ? 'is-active' : ''}}"
                   href="{{route('finder', ['brand' => optional($selectedBrand)->id, 'model' => optional($selectedModel)->id, 'category' => $chip->id])}}">{{$chip->title}}<small>{{number_format($chip->total)}}</small></a>
            @endforeach
        </nav>
    @endif

    @if($product_total == 0)
        <section class="mp-empty mp-search-empty">
            <span class="mp-empty__icon"><i class="fas fa-car-crash"></i></span>
            <h2>هنوز محصولی برای «{{$title}}» ثبت نشده است</h2>
            <ul class="mp-search-empty__tips">
                <li><i class="fas fa-check"></i>نوع قطعه را روی «همه قطعات» بگذارید</li>
                <li><i class="fas fa-check"></i>فقط برند خودرو را انتخاب کنید تا محصولات همه مدل‌ها را ببینید</li>
                <li><i class="fas fa-check"></i>برای استعلام قطعه با کارشناسان ما در واتس‌اپ گفتگو کنید</li>
            </ul>
            <a href="https://api.whatsapp.com/send?phone={{config('setting.whatsapp')}}" target="_blank" rel="noopener" class="mp-btn"><i class="fab fa-whatsapp"></i>استعلام از کارشناس</a>
        </section>
    @else
        <section class="mp-search-section" id="search-products">
            <header class="mp-plp__toolbar">
                <h2 class="mp-plp__toolbar-title"><i class="fas fa-box"></i>{{$title}}</h2>
                <span class="mp-cart__count">{{number_format($product_total)}} کالا</span>
            </header>
            <div class="mp-grid mp-grid--wide">
                @include('part.card', ['size' => 'col-xs-12 col-sm-4 col-lg-2', 'products' => $products])
            </div>
            <div class="mp-plp__paginate" id="paginate">
                {{$products->links('part.pagination')}}
            </div>
        </section>
    @endif
</main>

@include('part.footer')
</body>
</html>
