<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <title>پیگیری سفارش - {{config('setting.brand.name')}}</title>
    <meta charset="utf-8">
    <meta name="description" content="پیگیری آنلاین وضعیت سفارش‌های خریداران از فروشگاه {{config('setting.brand.name')}}. جهت اطلاع از روند ارسال و کد رهگیری پستی، اطلاعات سفارش خود را وارد کنید." />
    <meta name="robots" content="noindex, follow">
    @include('part.head')
    <link rel="stylesheet" href="{{asset('css/checkout-2026.css?v=hl1')}}">
</head>
<body class="mp-checkout-page mp-tracking-page">
@include('part.header')
<main class="mp-track-page">
    <section class="mp-track-hero">
        <span class="mp-track-hero__icon"><i class="fas fa-shipping-fast"></i></span>
        <div>
            <h1>پیگیری سفارش</h1>
            <p>وضعیت سفارش و کد رهگیری پستی خود را در هر لحظه مشاهده کنید.</p>
        </div>
    </section>

    @if(is_null($order))
        <div class="mp-track-layout">
            <section class="mp-pay-card mp-track-form">
                <h2 class="mp-pay-card__title"><span class="mp-pay-card__num"><i class="fas fa-search"></i></span>اطلاعات سفارش</h2>
                <p class="mp-track-form__hint">برای پیگیری سفارش، لطفاً شماره سفارش و شماره موبایل خود که با آن سفارش ثبت کرده اید، را وارد کنید.</p>

                @if($errors->any())
                    <div class="mp-pay-alert">
                        <span class="mp-pay-alert__icon"><i class="fas fa-exclamation-triangle"></i></span>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li class="error_label">{{$error}}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="post" action="{{asset('tracking')}}" class="mp-pay">
                    <div class="mp-fields">
                        <div class="mp-field">
                            <label for="order-id">شماره سفارش</label>
                            <div class="mp-input"><i class="fas fa-hashtag"></i>
                                <input type="text" id="order-id" name="factor_code" value="{{old('factor_code')}}" class="form-control" placeholder="مثلا ۰۵۰۶۲۴۰۰۰۱" inputmode="numeric" dir="ltr">
                            </div>
                        </div>
                        <div class="mp-field">
                            <label for="track-mobile">شماره موبایل</label>
                            <div class="mp-input"><i class="fas fa-mobile-alt"></i>
                                <input type="text" id="track-mobile" name="mobile" value="{{old('mobile')}}" class="form-control" placeholder="شماره موبایل سفارش دهنده" inputmode="numeric" dir="ltr">
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="mp-btn mp-track-form__submit"><i class="fas fa-search-location"></i>پیگیری سفارش</button>
                </form>
            </section>

            <aside class="mp-track-help">
                <p class="mp-pay-card__title">شماره سفارش کجاست؟</p>
                <ul>
                    <li><span><i class="fas fa-receipt"></i></span>در صفحه فاکتور، بلافاصله پس از پرداخت موفق</li>
                    <li><span><i class="fas fa-sms"></i></span>در پیامک تایید سفارش که برای شما ارسال شده</li>
                    <li><span><i class="fas fa-user-circle"></i></span>در بخش سفارش‌های حساب کاربری شما</li>
                </ul>
                <a href="{{asset('client')}}" class="mp-btn mp-btn--ghost mp-btn--block"><i class="far fa-user"></i>ورود به حساب کاربری</a>
            </aside>
        </div>
    @else
        <?php
        $is_canceled = $order->status === \App\Enums\OrderStatus::CANCELED;
        $status_percent = \App\Enums\OrderStatus::percent($order->status);
        ?>
        <section class="mp-result mp-track-result {{$is_canceled ? 'is-canceled' : ''}}">
            <div class="mp-track-result__top">
                <div class="mp-invoice-code">
                    <span>شماره سفارش</span>
                    <strong>{{$order->factor_code}}</strong>
                </div>
                <span class="mp-track-status mp-track-status--{{\App\Enums\OrderStatus::labelClass($order->status)}}">
                    <i class="fas fa-circle"></i>{{\App\Enums\OrderStatus::forHuman($order->status)}}
                </span>
            </div>

            @if($is_canceled)
                <div class="mp-pay-alert mp-track-canceled">
                    <span class="mp-pay-alert__icon"><i class="fas fa-ban"></i></span>
                    <div><strong>این سفارش لغو شده است.</strong><br>برای اطلاعات بیشتر با پشتیبانی {{config('setting.brand.name')}} تماس بگیرید.</div>
                </div>
            @else
                <ol class="mp-track">
                    <li class="is-done"><span><i class="fas fa-check"></i></span>ثبت شده</li>
                    <li class="{{$status_percent >= 50 ? 'is-done' : 'is-current'}}"><span><i class="fas fa-box-open"></i></span>در حال آماده سازی</li>
                    <li class="{{$status_percent >= 100 ? 'is-done' : ($status_percent >= 75 ? 'is-done' : ($status_percent >= 50 ? 'is-current' : ''))}}"><span><i class="fas fa-shipping-fast"></i></span>ارسال شده</li>
                    <li class="{{$status_percent >= 100 ? 'is-done' : ($status_percent >= 75 ? 'is-current' : '')}}"><span><i class="fas fa-home"></i></span>تحویل داده شد</li>
                </ol>
            @endif

            @if($order->tracking)
                <a class="mp-track-post" href="https://tracking.post.ir/?id={{$order->tracking}}" rel="nofollow" target="_blank">
                    <span class="mp-track-post__icon"><i class="fas fa-mail-bulk"></i></span>
                    <span class="mp-track-post__text">
                        <small>کد رهگیری پست</small>
                        <strong dir="ltr">{{$order->tracking}}</strong>
                    </span>
                    <span class="mp-track-post__go">پیگیری در سایت پست<i class="fas fa-external-link-alt"></i></span>
                </a>
            @endif
        </section>

        <div class="mp-cart mp-invoice">
            <section class="mp-cart__items">
                <header class="mp-cart__head">
                    <h2 class="mp-invoice__title">جزئیات سفارش</h2>
                </header>
                <dl class="mp-invoice__meta mp-track-meta">
                    <div><dt>نام مشتری</dt><dd>{{$order->customer['name']}}</dd></div>
                    <div><dt>تاریخ سفارش</dt><dd>{{\Morilog\Jalali\Jalalian::fromDateTime($order->created_at)->format('Y/m/d')}} <small>({{$order->created_at->diffForHumans()}})</small></dd></div>
                    <div><dt>آخرین تغییر وضعیت</dt><dd>{{$order->updated_at->diffForHumans()}}</dd></div>
                    <div><dt>مبلغ سفارش</dt><dd>{{number_format($order->payable)}} تومان</dd></div>
                </dl>
            </section>

            <aside class="mp-cart__summary">
                @if($order->cart && $order->cart->items->count() > 0)
                    <div class="mp-summary mp-pay-items">
                        <div class="mp-summary__head">
                            <span>کالاهای سفارش</span>
                            <span class="mp-cart__count">{{$order->cart->items->count()}} کالا</span>
                        </div>
                        <ul class="mp-pay-items__list">
                            @foreach($order->cart->items as $item)
                                <li>
                                    <span class="mp-pay-items__img">
                                        <img src="{{\App\Libraries\Helper::image(@$item->product->file->data->url)}}" alt="{{optional($item->product)->name}}">
                                        @if($item->quantity > 1)<span class="mp-pay-items__qty">{{$item->quantity}}</span>@endif
                                    </span>
                                    <span class="mp-pay-items__name">{{optional($item->product)->name}}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <a href="{{asset('tracking')}}" class="mp-btn mp-btn--ghost mp-btn--block"><i class="fas fa-redo"></i>پیگیری سفارش دیگر</a>
            </aside>
        </div>
    @endif
</main>
@include('part.footer')
</body>
</html>
