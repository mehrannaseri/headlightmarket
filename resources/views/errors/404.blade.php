<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>یافت نشد | {{config('setting.brand.name')}}</title>
    <link rel="canonical" href="{{url()->current()}}">
    <meta name="robots" content="noindex, nofollow">
    @include('part.head')
</head>
<body class="mp-404-page">
@include('part.header')

<main class="mp-404">
    <section class="mp-404__card">
        <div class="mp-404__art" aria-hidden="true">
            <span class="mp-404__blob mp-404__blob--a"></span>
            <span class="mp-404__blob mp-404__blob--b"></span>
            <span class="mp-404__digits">4<span class="mp-404__zero"><i class="fas fa-search"></i></span>4</span>
        </div>

        <h1 class="mp-404__title">صفحه مورد نظر یافت نشد</h1>
        <p class="mp-404__text">ممکن است آدرس را اشتباه وارد کرده باشید یا این صفحه حذف یا جابجا شده باشد. از جستجو یا لینک‌های زیر استفاده کنید.</p>

        <form action="{{route('search')}}" class="mp-search mp-404__search" role="search">
            <i class="fas fa-search mp-search__icon"></i>
            <input name="q" type="search" placeholder="دنبال چه محصولی هستید؟" aria-label="جستجو" autocomplete="off">
            <button type="submit">جستجو</button>
        </form>

        <div class="mp-404__actions">
            <a href="{{asset('/')}}" class="mp-btn"><i class="fas fa-home"></i>صفحه اصلی</a>
            <a href="javascript:history.back()" class="mp-btn mp-btn--ghost"><i class="fas fa-arrow-right"></i>بازگشت به صفحه قبل</a>
        </div>
    </section>

    <nav class="mp-404__links" aria-label="لینک‌های مفید">
        <a href="{{asset('/')}}" class="mp-404__link">
            <span><i class="fas fa-store"></i></span>
            <strong>فروشگاه</strong><small>جدیدترین محصولات</small>
        </a>
        <a href="{{asset('cart')}}" class="mp-404__link">
            <span><i class="fas fa-shopping-bag"></i></span>
            <strong>سبد خرید</strong><small>ادامه خرید</small>
        </a>
        <a href="{{asset('tracking')}}" class="mp-404__link">
            <span><i class="fas fa-shipping-fast"></i></span>
            <strong>پیگیری سفارش</strong><small>وضعیت ارسال</small>
        </a>
        <a href="{{asset('blog')}}" class="mp-404__link">
            <span><i class="fas fa-feather-alt"></i></span>
            <strong>وبلاگ</strong><small>راهنمای خرید</small>
        </a>
    </nav>
</main>

@include('part.footer')
</body>
</html>
