@php use Illuminate\Support\Facades\Session; @endphp
    <!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <title>نتیجه پرداخت - {{config('setting.brand.name')}}</title>
    <meta charset="utf-8">
    <meta name="description"
          content="{{config('setting.brand.name')}}، فروشگاه تخصصی چراغ، کاسه چراغ و لامپ خودرو."/>
    <meta name="robots" content="noindex, follow">
    @include('part.head')
    <link rel="stylesheet preload" as="style" href="{{asset('css/cart-progress.css')}}">
</head>
<body class="mp-checkout-page">
@include('part.cart-header', ['cart' => [], 'percent' => 100])
<main class="mp-cart-page mp-invoice-page">
    @if(! isset($factor) || ! $factor)
        {{-- ============ Error / not found ============ --}}
        <section class="mp-result mp-result--error">
            @if(Session::has('error'))
                <span class="mp-result__icon"><i class="fas fa-times"></i></span>
                <h1>پرداخت با خطا مواجه شد!</h1>
                <p class="mp-result__msg">{{Session::get('error')}}</p>
                <p class="mp-result__hint">در صورتی که مبلغی از حساب شما کسر شده باشد، طی ۷۲ ساعت به حساب شما بازگردانده می‌شود.</p>
                <div class="mp-result__actions">
                    <a href="{{asset('/cart')}}" class="mp-btn"><i class="fas fa-redo"></i>تلاش مجدد برای پرداخت</a>
                    <a href="{{asset('/')}}" class="mp-btn mp-btn--ghost"><i class="fas fa-store"></i>بازگشت به فروشگاه</a>
                </div>
            @else
                <span class="mp-result__icon mp-result__icon--muted"><i class="fas fa-search"></i></span>
                <h1>متاسفیم &#128577;</h1>
                <p class="mp-result__msg">سفارش مورد نظر شما یافت نشد.</p>
                <p class="mp-result__hint">اگر فکر میکنید اشتباهی رخ داده است خوشحال میشیم با ما در میان بذارید</p>
                <div class="mp-result__actions">
                    <a href="{{asset('tracking')}}" class="mp-btn"><i class="fas fa-box"></i>پیگیری سفارش</a>
                    <a href="{{asset('/')}}" class="mp-btn mp-btn--ghost"><i class="fas fa-store"></i>بازگشت به فروشگاه</a>
                </div>
            @endif
        </section>
    @else
        <?php
        $status_percent = \App\Enums\OrderStatus::percent($factor->status);
        $address = $factor->address;
        ?>
        {{-- ============ Success ============ --}}
        <section class="mp-result mp-result--success">
            <span class="mp-result__icon"><i class="fas fa-check"></i></span>
            <h1>با تشکر از اعتماد شما</h1>
            <p class="mp-result__msg">سفارش شما با موفقیت ثبت شد</p>
            <div class="mp-invoice-code">
                <span>شماره سفارش</span>
                <strong id="factorCode">{{$factor->factor_code}}</strong>
                <button type="button" class="mp-invoice-code__copy" onclick="mpCopyCode(this)" aria-label="کپی شماره سفارش"><i class="far fa-copy"></i></button>
            </div>

            <ol class="mp-track">
                <li class="is-done"><span><i class="fas fa-check"></i></span>ثبت و پرداخت</li>
                <li class="{{$status_percent >= 50 ? 'is-done' : 'is-current'}}"><span><i class="fas fa-clipboard-check"></i></span>تایید و آماده‌سازی</li>
                <li class="{{$status_percent >= 75 ? 'is-done' : ''}}"><span><i class="fas fa-shipping-fast"></i></span>تحویل به پست</li>
                <li class="{{$status_percent >= 100 ? 'is-done' : ''}}"><span><i class="fas fa-home"></i></span>تحویل سفارش</li>
            </ol>
        </section>

        <div class="mp-cart mp-invoice">
            <section class="mp-cart__items">
                <header class="mp-cart__head">
                    <h2 class="mp-invoice__title">آیتم های سفارش</h2>
                    <span class="mp-cart__count">{{$factor->cart->items->count()}} کالا</span>
                </header>
                <div class="mp-pay-items__list mp-invoice__items">
                    @foreach($factor->cart->items as $item)
                        <div class="mp-invoice__item">
                            <span class="mp-pay-items__img">
                                <img src="{{\App\Libraries\Helper::image(@$item->product->file->data->url)}}" alt="{{$item->product->name}}">
                            </span>
                            <span class="mp-invoice__item-info">
                                <span class="mp-pay-items__name">{{$item->product->name}} {{! is_null($item->value) ? ' - '.$item->value->value : ''}}</span>
                                <small>{{$item->quantity}} عدد</small>
                            </span>
                            <span class="mp-pay-items__price">{{number_format($item->amount)}} تومان</span>
                        </div>
                    @endforeach
                </div>

                <div class="mp-invoice__totals">
                    <ul class="mp-summary__list">
                        <li><span>جمع کالاها</span><span>{{number_format($factor->amount)}} تومان</span></li>
                        @if($factor->discount > 0)
                            <li class="mp-summary__discount"><span>تخفیف</span><span>{{number_format($factor->discount)}} تومان</span></li>
                        @endif
                        <li><span><i class="fas fa-truck"></i> هزینه ارسال</span><span>{{$factor->shipping > 0 ? number_format($factor->shipping).' تومان' : 'رایگان'}}</span></li>
                    </ul>
                    <div class="mp-summary__payable">
                        <span>مبلغ پرداخت شده</span>
                        <span>{{number_format($factor->payable)}} تومان</span>
                    </div>
                </div>
            </section>

            <aside class="mp-cart__summary">
                <div class="mp-summary checkout-summary">
                    <div class="mp-summary__head">
                        <span>جزییات سفارش</span>
                        <span class="mp-summary__tag mp-summary__tag--ok">تسویه شده</span>
                    </div>
                    <dl class="mp-invoice__meta">
                        <div><dt>شماره سفارش</dt><dd dir="ltr">{{$factor->factor_code}}</dd></div>
                        @if($factor->created_at)
                            <div><dt>تاریخ ثبت</dt><dd>{{\Morilog\Jalali\Jalalian::fromDateTime($factor->created_at)->format('Y/m/d - H:i')}}</dd></div>
                        @endif
                        <div><dt>وضعیت</dt><dd><span class="mp-invoice__status">{{\App\Enums\OrderStatus::forHuman($factor->status)}}</span></dd></div>
                        <div><dt>درگاه پرداخت</dt><dd>{{$factor->gateway}}</dd></div>
                        @if(isset($factor->customer['name']))
                            <div><dt>گیرنده</dt><dd>{{$factor->customer['name']}}</dd></div>
                        @endif
                        @if(isset($factor->customer['mobile']))
                            <div><dt>شماره تماس</dt><dd dir="ltr">{{$factor->customer['mobile']}}</dd></div>
                        @endif
                        @if($address)
                            <div class="mp-invoice__meta-full"><dt>آدرس</dt><dd>{{optional($address->city)->title ? $address->city->title.'، ' : ''}}{{$address->detail}}@if($address->zip_code)<br><small>کد پستی: {{$address->zip_code}}</small>@endif</dd></div>
                        @endif
                    </dl>
                    <a href="{{asset('tracking')}}" class="mp-btn mp-btn--block mp-summary__cta"><i class="fas fa-box"></i>پیگیری سفارش</a>
                    <div class="mp-invoice__actions">
                        <button type="button" class="mp-btn mp-btn--ghost" onclick="window.print()"><i class="fas fa-print"></i>چاپ فاکتور</button>
                        <a href="{{asset('/')}}" class="mp-btn mp-btn--ghost"><i class="fas fa-store"></i>ادامه خرید</a>
                    </div>
                </div>
            </aside>
        </div>
    @endif
</main>
@include('part.footer')
<script>
    function mpCopyCode(btn) {
        var code = document.getElementById('factorCode').textContent.trim();
        var done = function () {
            btn.innerHTML = '<i class="fas fa-check"></i>';
            setTimeout(function () { btn.innerHTML = '<i class="far fa-copy"></i>'; }, 1600);
        };
        if (navigator.clipboard) navigator.clipboard.writeText(code).then(done);
        else { var t = document.createElement('textarea'); t.value = code; document.body.appendChild(t); t.select(); document.execCommand('copy'); t.remove(); done(); }
    }
</script>
</body>
</html>
