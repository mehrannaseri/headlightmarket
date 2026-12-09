<link rel="stylesheet" href="{{asset('css/checkout-2026.css?v=hl4')}}">
<header class="mp-checkout-head">
    <a class="mp-checkout-head__logo" href="{{asset('/')}}" aria-label="{{config('setting.brand.name')}}">@include('part.logo', ['uid' => 'c'])
    </a>

    <nav class="mp-steps" aria-label="مراحل خرید">
        <a href="{{\Illuminate\Support\Facades\URL::asset('cart')}}" class="mp-steps__item is-done {{$percent == 0 ? 'is-current' : ''}}">
            <span class="mp-steps__dot"><i class="fas fa-shopping-bag"></i></span>
            <span class="mp-steps__label">سبد خرید</span>
        </a>
        <span class="mp-steps__line {{$percent >= 50 ? 'is-done' : ''}}"></span>
        <a href="{{\Illuminate\Support\Facades\URL::asset('payment')}}" class="mp-steps__item {{$percent >= 50 ? 'is-done' : ''}} {{$percent == 50 ? 'is-current' : ''}}">
            <span class="mp-steps__dot"><i class="fas fa-map-marker-alt"></i></span>
            <span class="mp-steps__label">اطلاعات گیرنده</span>
        </a>
        <span class="mp-steps__line {{$percent == 100 ? 'is-done' : ''}}"></span>
        <a href="#" class="mp-steps__item {{$percent == 100 ? 'is-done is-current' : ''}}">
            <span class="mp-steps__dot"><i class="fas fa-receipt"></i></span>
            <span class="mp-steps__label">مشاهده فاکتور</span>
        </a>
    </nav>

    <a class="mp-checkout-head__back" href="{{asset('/')}}"><i class="fas fa-arrow-right"></i><span>بازگشت به فروشگاه</span></a>
</header>
