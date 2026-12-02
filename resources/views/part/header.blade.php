@php use Illuminate\Support\Facades\URL; @endphp
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-E2N5NB06SB"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-E2N5NB06SB');

</script>
<?php
    \App\Libraries\Cookie::set();
    ?>
@if(isset($model))
    {!! \App\Libraries\Helper::faq($model) !!}
@endif
<?php
$cart = \App\Models\Cart::getActive();
?>
@if(config('payment.torobpay.enabled'))
<div class="mp-installment-trust" role="note" aria-label="خرید نقدی و اقساطی با قیمت یکسان">
    <span class="mp-installment-trust__brand">
        <img src="{{ asset('img/site/torobpay-logo.png') }}" width="30" height="30" alt="ترب‌پی">
        <span>خرید قسطی با ترب‌پی</span>
    </span>
    <strong class="mp-installment-trust__message">قیمت نقد و اقساط، یکسانه!</strong>
    <strong class="mp-installment-trust__mobile">نقد و اقساط یک‌قیمت؛ بدون کارمزد اضافی</strong>
    <span class="mp-installment-trust__badge"><i class="fas fa-check-circle" aria-hidden="true"></i> اقساط بدون کارمزد اضافی</span>
</div>
@endif
<div class="mp-topbar">
    <div class="mp-topbar__msg">
        <span class="mp-topbar__led" aria-hidden="true"></span>
        <span>{{config('setting.brand.tagline')}} — ارسال به سراسر ایران</span>
    </div>
    <nav class="mp-topbar__links hidden-xs">
        <a href="{{asset('tracking')}}"><i class="fas fa-box"></i>پیگیری سفارش</a>
        <a href="{{asset('blog')}}"><i class="fas fa-feather-alt"></i>وبلاگ</a>
    </nav>
</div>

<header class="mp-header" id="mpHeader">
    <div class="mp-header__bar">
        <button type="button" class="mp-icon-btn mp-burger" aria-label="منو"
                onclick="event.stopPropagation(); $('.mobile_menu_box').removeClass('open'); $('.megamenu-wrapper').toggleClass('so-megamenu-active');">
            <i class="fas fa-bars"></i>
        </button>

        <a class="mp-logo" href="{{asset('/')}}" aria-label="{{config('setting.brand.name')}} - صفحه اصلی">
            @if(URL::current().'/' == URL::asset(''))
                <h1>
            @endif
                    @include('part.logo', ['uid' => 'h'])
                    @if(URL::current().'/' == URL::asset(''))
                        <span class="mp-sr-only">{{config('setting.brand.name')}} | {{config('setting.brand.tagline')}}</span>
                    @endif
            @if(URL::current().'/' == URL::asset(''))
                </h1>
            @endif
        </a>

        <form action="{{route('search')}}" class="mp-search" role="search">
            <i class="fas fa-search mp-search__icon"></i>
            <input name="q" type="search" placeholder="جستجوی چراغ، کاسه چراغ یا مدل خودرو…" aria-label="جستجو" autocomplete="off">
            <button type="submit">جستجو</button>
        </form>

        <div class="mp-actions">
            @if(!Auth::guard('customer')->check())
                <a class="mp-action mp-action--account" href="{{asset('login')}}">
                    <i class="far fa-user"></i>
                    <span class="mp-action__label">ورود | ثبت‌نام</span>
                </a>
            @else
                <div class="dropdown mp-account">
                    <button type="button" class="mp-action mp-action--account dropdown-toggle" data-toggle="dropdown">
                        <i class="far fa-user"></i>
                        <span class="mp-action__label">{{Auth::user()->name != null ? Auth::user()->name: 'حساب کاربری' }}</span>
                        <i class="fas fa-chevron-down mp-action__caret"></i>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a href="{{asset('client')}}"><i class="far fa-id-card"></i>پروفایل</a></li>
                        <li><a href="{{asset('client/logout')}}"><i class="fas fa-sign-out-alt"></i>خروج از حساب</a></li>
                    </ul>
                </div>
            @endif

            <div class="mp-cart">
                <span class="shopping_card mp-action mp-action--cart" onclick="toggle('shopping_toggle')">
                    <span class="mp-cart__icon">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="badge" id="cartBadge">{{$cart ? $cart->items->count() : 0}}</span>
                    </span>
                    <span class="mp-action__label">
                        <small>سبد خرید</small>
                        <span class="total_price"><span id="cartTotalPrice">{{$cart ? number_format($cart->amount) : 0}}</span> تومان</span>
                    </span>
                </span>

                <div class="shopping_toggle mp-cart__panel">
                    <div id="cartItems">
                        @if($cart)
                            @include('part.cartItems', ['cart' => $cart])
                        @else
                            <p class="empty-cart">
                                سبد خرید شما خالی است
                            </p>
                        @endif
                    </div>
                    <div class="mp-cart__btns" id="cart-btns" style="display: {{$cart ? 'block' : 'none'}}">
                        <a href="{{url('/cart')}}" class="btn custom_btn blue"><i class="fas fa-shopping-bag"></i>مشاهده سبد خرید</a>
                        <a href="{{url('/payment')}}" class="btn custom_btn pull-left"><i class="far fa-credit-card"></i>پرداخت نهایی</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="menu mp-nav">
        <div class="main-menu">
            <div class="responsive so-megamenu megamenu-style-dev">
                <nav class="navbar-default">
                    <div class=" container-megamenu  horizontal open ">
                        <div class="navbar-header">
                            <button type="button" id="show-megamenu" data-toggle="collapse" class="navbar-toggle">
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                            </button>
                        </div>
                        <div class="megamenu-wrapper">
                            <div class="mp-drawer__head">
                                @include('part.logo', ['uid' => 'd', 'size' => 'sm'])
                                <span id="remove-megamenu" class="fa fa-times"></span>
                            </div>
                            <div class="megamenu-pattern">
                                <div class="container-mega">
                                    <ul class="megamenu" data-transition="slide" data-animationtime="250">
                                        {!! \App\Libraries\Menu::generate() !!}
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</header>
<div class="mp-drawer-backdrop" onclick="$('.megamenu-wrapper').removeClass('so-megamenu-active');"></div>
