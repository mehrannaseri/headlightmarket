<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <title>ناحیه کاربری مشتریان {{config('setting.brand.name')}}</title>
  <meta charset="utf-8">
    <meta name="robots" content="noindex, follow">
    @include('part.head')
    <link rel="stylesheet" href="{{asset('css/checkout-2026.css?v=hl2')}}">
    <link rel="stylesheet" href="{{asset('css/profile-2026.css?v=hl1')}}">
</head>
<body class="mp-checkout-page mp-profile-page">
@include('part.header')
<?php
$display_name = optional($user)->name ?: 'کاربر '.config('setting.brand.name');
$active_orders = $orders->filter(function($o){ return in_array($o->status, [\App\Enums\OrderStatus::PENDING, \App\Enums\OrderStatus::ACCEPTED, \App\Enums\OrderStatus::SHIPPING], true); })->count();
?>
<main class="mp-profile">
    {{-- ============ Profile header ============ --}}
    <section class="mp-profile__hero">
        <div class="mp-profile__user">
            <span class="mp-profile__avatar">{{mb_substr($display_name, 0, 1)}}</span>
            <div>
                <h1 class="custom_lable">{{$display_name}}</h1>
                <span class="mp-profile__mobile" dir="ltr">{{optional($user)->mobile}}</span>
            </div>
        </div>
        <div class="mp-profile__stats">
            <div><strong>{{$orders->count()}}</strong><span>سفارش</span></div>
            <div><strong>{{$active_orders}}</strong><span>در جریان</span></div>
            <div><strong>{{$user->addresses->count()}}</strong><span>آدرس</span></div>
        </div>
        <a class="mp-profile__logout" href="{{asset('client/logout')}}"><i class="fas fa-sign-out-alt"></i><span>خروج از حساب</span></a>
    </section>

    <div class="mp-profile__layout">
        {{-- ============ Side tabs ============ --}}
        <nav class="mp-profile__nav" role="tablist">
            <button type="button" class="mp-profile__tab" data-tab="orders" role="tab"><i class="fas fa-box"></i>سفارش‌های من<span class="mp-tabs__count">{{$orders->count()}}</span></button>
            <button type="button" class="mp-profile__tab" data-tab="addresses" role="tab"><i class="fas fa-map-marker-alt"></i>آدرس‌های من<span class="mp-tabs__count">{{$user->addresses->count()}}</span></button>
            <a class="mp-profile__tab" href="{{asset('tracking')}}"><i class="fas fa-shipping-fast"></i>پیگیری سفارش</a>
            <a class="mp-profile__tab" href="{{asset('cart')}}"><i class="fas fa-shopping-bag"></i>سبد خرید</a>
            <a class="mp-profile__tab mp-profile__tab--danger" href="{{asset('client/logout')}}"><i class="fas fa-sign-out-alt"></i>خروج از حساب</a>
        </nav>

        <div class="mp-profile__content">
            {{-- ============ Orders ============ --}}
            <section class="mp-profile__panel" id="tab-orders" role="tabpanel">
                <header class="mp-cart__head"><h2 class="mp-invoice__title">سفارش‌های من</h2></header>
                @if($orders->count() === 0)
                    <div class="mp-profile-empty">
                        <span class="mp-profile-empty__icon"><i class="fas fa-box-open"></i></span>
                        <p>شما هیچ سفارشی ندارید</p>
                        <a href="{{asset('/')}}" class="mp-btn"><i class="fas fa-store"></i>شروع خرید</a>
                    </div>
                @else
                    <div class="mp-orders">
                        @foreach($orders as $order)
                            <article class="mp-order">
                                <div class="mp-order__head">
                                    <div class="mp-order__code">
                                        <small>شماره سفارش</small>
                                        <strong dir="ltr">{{$order->factor_code}}</strong>
                                    </div>
                                    <span class="mp-track-status mp-track-status--{{\App\Enums\OrderStatus::labelClass($order->status)}}"><i class="fas fa-circle"></i>{{\App\Enums\OrderStatus::forHuman($order->status)}}</span>
                                </div>
                                <div class="mp-order__body">
                                    <dl class="mp-order__meta">
                                        <div><dt>تاریخ</dt><dd>{{\Morilog\Jalali\Jalalian::fromCarbon($order->created_at)->format('Y/m/d')}}</dd></div>
                                        <div><dt>مبلغ سفارش</dt><dd>{{number_format($order->amount)}} تومان</dd></div>
                                        @if($order->discount > 0)
                                            <div><dt>تخفیف</dt><dd class="is-discount">{{number_format($order->discount)}} تومان</dd></div>
                                        @endif
                                        <div><dt>مبلغ پرداختی</dt><dd class="is-total">{{number_format($order->payable)}} تومان</dd></div>
                                    </dl>
                                    <div class="mp-order__progress"><span style="width: {{\App\Enums\OrderStatus::percent($order->status)}}%"></span></div>
                                </div>
                                <div class="mp-order__actions">
                                    <span class="mp-order__count"><i class="fas fa-cubes"></i>{{optional($order->cart)->items ? $order->cart->items->count() : 0}} کالا</span>
                                    <button type="button" onclick="showDetail({{$order->id}})" class="mp-btn mp-btn--ghost"><i class="far fa-eye"></i>مشاهده جزییات</button>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- ============ Addresses ============ --}}
            <section class="mp-profile__panel" id="tab-addresses" role="tabpanel">
                <header class="mp-cart__head"><h2 class="mp-invoice__title">آدرس‌های من</h2></header>
                <div class="mp-addresses">
                    @foreach($user->addresses as $address)
                        <article class="mp-address">
                            <span class="mp-address__icon"><i class="fas fa-map-marker-alt"></i></span>
                            <div class="mp-address__body">
                                <strong>{{optional($address)->name ?: 'آدرس'}}</strong>
                                <p>{{optional($address->city)->title ? $address->city->title.'، ' : ''}}{{optional($address)->detail}}</p>
                                <small><i class="fas fa-mail-bulk"></i>کدپستی: <span dir="ltr">{{optional($address)->zip_code}}</span></small>
                            </div>
                        </article>
                    @endforeach
                    <button type="button" class="mp-address mp-address--add" onclick="mpOpenModal('addressModal')">
                        <span class="mp-address__icon"><i class="fas fa-plus"></i></span>
                        <strong>افزودن آدرس جدید</strong>
                    </button>
                </div>
            </section>
        </div>
    </div>
</main>

{{-- ============ Add address modal ============ --}}
<div id="addressModal" class="mp-modal" role="dialog" aria-modal="true" aria-labelledby="addressModalTitle">
    <div class="mp-modal__dialog">
        <div class="mp-modal__head">
            <h4 id="addressModalTitle">افزودن آدرس جدید</h4>
            <button type="button" class="mp-modal__close" onclick="mpCloseModal('addressModal')" aria-label="بستن"><i class="fas fa-times"></i></button>
        </div>
        <form action="/" class="mp-pay mp-modal__body" onsubmit="event.preventDefault(); saveAddress();">
            <div class="mp-fields">
                <div class="mp-field">
                    <label for="title">عنوان آدرس</label>
                    <input type="text" id="title" class="form-control" placeholder="مثلا خانه یا محل کار">
                    <span class="error" id="error-title"></span>
                </div>
                <div class="mp-field">
                    <label for="zip_code">کد پستی</label>
                    <input type="text" id="zip_code" class="form-control" placeholder="کد پستی ۱۰ رقمی" inputmode="numeric" maxlength="10" dir="ltr">
                    <span class="error" id="error-zip_code"></span>
                </div>
                <div class="mp-field">
                    <label for="province">استان</label>
                    <select name="province" onchange="loadCities()" id="province" class="form-control">
                        <option disabled selected>انتخاب استان</option>
                        @foreach($provinces as $province)
                            <option value="{{$province->id}}">{{$province->title}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mp-field">
                    <label for="city">شهر</label>
                    <select name="city" id="city" class="form-control"></select>
                    <span class="error" id="error-city"></span>
                </div>
                <div class="mp-field mp-field--full">
                    <label for="detail">آدرس کامل</label>
                    <textarea class="form-control" rows="3" id="detail" placeholder="خیابان، کوچه، پلاک، واحد"></textarea>
                    <span class="error" id="error-detail"></span>
                </div>
            </div>
            <div class="mp-modal__foot">
                <button type="button" class="mp-btn mp-btn--ghost" onclick="mpCloseModal('addressModal')">انصراف</button>
                <button type="submit" class="mp-btn"><i class="fas fa-check"></i>ثبت آدرس</button>
            </div>
        </form>
    </div>
</div>

{{-- ============ Order detail modal ============ --}}
<div id="detailModal" class="mp-modal" role="dialog" aria-modal="true" aria-labelledby="detailModalTitle">
    <div class="mp-modal__dialog">
        <div class="mp-modal__head">
            <h4 id="detailModalTitle">جزییات خرید</h4>
            <button type="button" class="mp-modal__close" onclick="mpCloseModal('detailModal')" aria-label="بستن"><i class="fas fa-times"></i></button>
        </div>
        <div class="mp-modal__body">
            <div id="detailContent"></div>
        </div>
    </div>
</div>
  @include('part.footer')
<script>
    @if(Session::has('success'))
    document.addEventListener('DOMContentLoaded', function () { $.notify(
        "{{\Illuminate\Support\Facades\Session::get('success')}}",
        "success",
        { globalPosition:"bottom right" }
    ); });
    @endif

    function showDetail(id){
        var box = document.getElementById('detailContent');
        box.innerHTML = '<div class="mp-modal__loading"><i class="fas fa-circle-notch fa-spin"></i></div>';
        mpOpenModal('detailModal');
        $.ajax({
            url: "{{asset('client/orders/')}}/"+id,
            type : 'GET',
            success: function(result){
                box.innerHTML = result.data;
            }});
    }

    // ---- lightweight modals (Bootstrap JS loads late on this site) ----
    function mpOpenModal(id) {
        var m = document.getElementById(id);
        m.classList.add('is-open');
        document.documentElement.classList.add('mp-modal-open');
        var f = m.querySelector('input, select, textarea');
        if (f && id === 'addressModal') setTimeout(function () { f.focus(); }, 150);
    }
    function mpCloseModal(id) {
        document.getElementById(id).classList.remove('is-open');
        if (!document.querySelector('.mp-modal.is-open')) document.documentElement.classList.remove('mp-modal-open');
    }
    document.querySelectorAll('.mp-modal').forEach(function (m) {
        m.addEventListener('click', function (e) { if (e.target === m) mpCloseModal(m.id); });
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') document.querySelectorAll('.mp-modal.is-open').forEach(function (m) { mpCloseModal(m.id); });
    });
    // address.js calls $('#addressModal').modal('hide'); keep that working before and after Bootstrap loads
    (function () {
        function shim(action) {
            return this.each(function () { action === 'hide' ? mpCloseModal(this.id) : mpOpenModal(this.id); });
        }
        var tries = 0;
        (function install() {
            if (window.jQuery && $.fn.modal !== shim) $.fn.modal = shim;
            if (++tries < 60) setTimeout(install, 500);
        })();
    })();

    // ---- tabs (supports #orders / #addresses in the URL) ----
    (function () {
        var tabs = document.querySelectorAll('.mp-profile__tab[data-tab]');
        function show(name) {
            tabs.forEach(function (t) { t.classList.toggle('is-active', t.getAttribute('data-tab') === name); });
            document.querySelectorAll('.mp-profile__panel').forEach(function (p) { p.classList.toggle('is-active', p.id === 'tab-' + name); });
        }
        tabs.forEach(function (t) {
            t.addEventListener('click', function () {
                show(t.getAttribute('data-tab'));
                if (history.replaceState) history.replaceState(null, '', '#' + t.getAttribute('data-tab'));
            });
        });
        var hash = location.hash.replace('#', '');
        show(hash === 'addresses' ? 'addresses' : 'orders');
    })();
</script>
<script>
    var url = '{{asset('')}}';
</script>
<script src="{{asset('js/address.js')}}"></script>
</body>
</html>
