<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    {!! \App\Libraries\Seo::metaTag('Cart') !!}
    <meta name="robots" content="noindex, follow">
    @include('part.head')
    <link rel="stylesheet preload" as="style" href="{{asset('css/cart-progress.css')}}">
</head>
<body class="mp-checkout-page">
    @include('part.cart-header', ['cart' => $cart, 'percent' => 0])

<main class="mp-cart-page">
    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>لطفاً سبد خرید خود را اصلاح کنید</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{$error}}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if(! $cart || $cart->items->count() == 0)
        <section class="mp-cart-empty">
            <span class="mp-cart-empty__icon"><i class="fas fa-shopping-basket"></i></span>
            <h1>سبد خرید شما در حال حاضر خالی است</h1>
            <p>شما هیچ محصولی در سبد خرید خود ندارید</p>
            <div class="mp-cart-empty__actions">
                <a href="/" class="mp-btn"><i class="fas fa-store"></i>مشاهده چراغ‌ها و قطعات</a>
                <a href="{{asset('tracking')}}" class="mp-btn mp-btn--ghost"><i class="fas fa-box"></i>پیگیری سفارش</a>
            </div>
        </section>
    @else
        <div class="mp-cart">
            <section class="mp-cart__items">
                <header class="mp-cart__head">
                    <h1>سبد خرید</h1>
                    <span class="mp-cart__count">{{$cart->items->count()}} کالا</span>
                </header>

                <div class="mp-cart__list">
                    @foreach($cart->items as $item)
                        <?php
                        if($item->variant){
                            $price = $item->product->getVariantPrice($item->variant);
                        }
                        else
                            $price = $item->product->getPrice();
                        ?>
                        <article class="mp-cart-item" id="{{$item->id}}">
                            <a class="mp-cart-item__img" href="{{\App\Libraries\Helper::link($item->product)}}">
                                <img src="{{\App\Libraries\Helper::image(@$item->product->file->data->url)}}" alt="{{$item->product->name}}">
                            </a>
                            <div class="mp-cart-item__info">
                                <a class="mp-cart-item__name" href="{{\App\Libraries\Helper::link($item->product)}}">{{$item->product->name}}</a>
                                @if($item->variant)
                                    <span class="mp-cart-item__variants">
                                        @foreach($item->variant->labels() as $label)
                                            <span class="mp-cart-item__variant">{{$label['attribute']}}: <strong>{{$label['value']}}</strong></span>
                                        @endforeach
                                    </span>
                                @endif
                                <div class="mp-cart-item__unit">
                                    @if($price[2] != 0)
                                        <span class="offered">{{number_format($price[0])}} تومان</span>
                                        <span class="off">{{number_format($price[1])}} تومان</span>
                                    @else
                                        <span>{{number_format($price[0])}} تومان</span>
                                    @endif
                                    <small>قیمت واحد</small>
                                </div>
                            </div>
                            <div class="mp-cart-item__side">
                                <div class="mp-cart-item__controls">
                                    <div class="select_number mp-stepper">
                                        <button type="button" onclick="updateCart({{$item->id}},{{($item->product->id*15)+8}}, 1)" class="btn" aria-label="افزایش"><i class="fas fa-plus"></i></button>
                                        <input type="text" id="cartNum{{$item->id}}" name="" value="{{$item->quantity}}" aria-label="تعداد" readonly>
                                        <button type="button" onclick="updateCart({{$item->id}}, {{($item->product->id*15)+8}}, -1)" class="btn" aria-label="کاهش"><i class="fas fa-minus"></i></button>
                                    </div>
                                    <button type="button" class="mp-cart-item__remove" onclick="deleteFromCart({{$item->id}})" title="حذف از سبد خرید" aria-label="حذف از سبد خرید">
                                        <i class="far fa-trash-alt"></i>
                                    </button>
                                </div>
                                <div class="mp-cart-item__total">
                                    <span id="totalAmount{{$item->id}}">{{number_format($item->amount)}}</span> تومان
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <aside class="mp-cart__summary">
                <div class="mp-summary checkout-summary">
                    <div class="mp-summary__head">
                        <span>پیش فاکتور</span>
                        <span class="mp-summary__tag">پرداخت نشده</span>
                    </div>
                    <ul class="mp-summary__list">
                        <li>
                            <span>جمع کالاها</span>
                            <span id="total">{{number_format($cart->amount + $cart->discount)}} تومان</span>
                        </li>
                        <li class="mp-summary__discount">
                            <span>تخفیف</span>
                            <span id="discount">{{number_format( $cart->discount)}} تومان</span>
                        </li>
                        <li>
                            <span><i class="fas fa-truck"></i> هزینه ارسال (پست پیشتاز)</span>
                            <span id="shippingPrice">{{$cart->shipping > 0 ? number_format($cart->shipping)." تومان" : "رایگان"}}</span>
                        </li>
                    </ul>
                    <div class="mp-summary__payable">
                        <span>مبلغ قابل پرداخت</span>
                        <span id="payable">{{number_format($cart->amount + $cart->shipping)}} تومان</span>
                    </div>
                    <a href="{{url('/payment')}}" class="mp-btn mp-btn--block mp-summary__cta"><i class="far fa-credit-card"></i>ادامه فرایند خرید</a>
                    <p class="mp-summary__note"><i class="fas fa-info-circle"></i>کالاهای موجود در سبد شما ثبت و رزرو نشده‌اند. برای ثبت سفارش، مراحل بعدی را تکمیل کنید.</p>
                </div>
                <ul class="mp-summary__perks">
                    <li><i class="fas fa-shield-alt"></i>ضمانت اصل بودن کالا</li>
                    <li><i class="fas fa-lock"></i>پرداخت امن اینترنتی</li>
                    <li><i class="fas fa-headset"></i>پشتیبانی ۷ روز هفته</li>
                </ul>
            </aside>
        </div>

        {{-- mobile sticky checkout bar --}}
        <div class="mp-cartbar">
            <div class="mp-cartbar__sum">
                <small>مبلغ قابل پرداخت</small>
                <strong class="mp-cartbar__payable">{{number_format($cart->amount + $cart->shipping)}} تومان</strong>
            </div>
            <a href="{{url('/payment')}}" class="mp-btn"><i class="far fa-credit-card"></i>ادامه خرید</a>
        </div>
    @endif
</main>


@include('part.footer')
  <script>
      var url = '{{asset('')}}';
  </script>
  <script src="{{asset('js/sweetalert.js')}}"></script>
  <script src="{{asset('js/cart.js')}}?v=3"></script>
  <script>
      // Keep the mobile bar in sync with the totals that cart.js updates.
      (function () {
          var payable = document.getElementById('payable');
          if (!payable) return;
          var bar = document.querySelector('.mp-cartbar__payable');
          function sync() {
              if (bar) bar.textContent = payable.textContent;
          }
          sync();
          if ('MutationObserver' in window) {
              new MutationObserver(sync).observe(payable, {childList: true, characterData: true, subtree: true});
          }
      })();
  </script>
</body>
</html>
