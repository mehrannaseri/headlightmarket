<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    {!! \App\Libraries\Seo::metaTag('Home') !!}
    <meta name="robots" content="noindex, follow">
    @include('part.head')
    <link rel="stylesheet preload" as="style" href="{{asset('css/cart-progress.css')}}">
    <link rel="stylesheet" href="{{asset('bower_components/select2/css/select2.css')}}">
</head>
<body class="mp-checkout-page">
@include('part.cart-header', ['cart' => $cart, 'percent' => 50])

<main class="mp-cart-page mp-pay-page">
    @if($errors->any() || Session::has('error'))
        <div class="mp-pay-alert" id="validation" role="alert">
            <span class="mp-pay-alert__icon"><i class="fas fa-exclamation-triangle"></i></span>
            <div>
                @if($errors->any())
                    <strong>لطفا موارد زیر را بررسی کنید</strong>
                    <ul>{!! implode('', $errors->all('<li>:message</li>')) !!}</ul>
                @endif
                @if(Session::has('error'))
                    <strong>برخی از محصولات در سبد خرید شما در انبار موجود نمی باشد</strong>
                    <ul>
                        @foreach(Session::get('error') as $key => $value)
                            @if($value == 0)
                                <li><b>{{$key}}</b> موجود نیست</li>
                            @else
                                <li>{{$value}} عدد از <b>{{$key}}</b> موجود است</li>
                            @endif
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    @endif

    <form action="{{route('payment')}}" method="post" id="paymentForm" class="mp-cart mp-pay">
        <div class="mp-pay__main">
            <header class="mp-cart__head">
                <h1>تکمیل سفارش و پرداخت</h1>
            </header>

            {{-- Recipient --}}
            <section class="mp-pay-card">
                <h2 class="mp-pay-card__title"><span class="mp-pay-card__num">۱</span>اطلاعات گیرنده</h2>
                <div class="mp-fields">
                    <div class="mp-field">
                        <label for="pay_name">نام و نام خانوادگی</label>
                        <div class="mp-input"><i class="far fa-user"></i>
                            <input type="text" id="pay_name" name="name" value="{{old('name', optional($user)->name)}}" placeholder="نام و نام خانوادگی گیرنده سفارش" class="form-control" autocomplete="name">
                        </div>
                    </div>
                    <div class="mp-field">
                        <label for="pay_mobile">شماره موبایل</label>
                        <div class="mp-input"><i class="fas fa-mobile-alt"></i>
                            <input type="text" id="pay_mobile" name="mobile" value="{{old('mobile', optional($user)->mobile)}}" placeholder="۰۹۱۲۳۴۵۶۷۸۹" class="form-control" inputmode="numeric" autocomplete="tel" dir="ltr">
                        </div>
                    </div>
                </div>
            </section>

            {{-- Address --}}
            <section class="mp-pay-card">
                <h2 class="mp-pay-card__title"><span class="mp-pay-card__num">۲</span>آدرس ارسال</h2>
                <div class="mp-fields" id="addressList">
                    <div class="mp-field">
                        <label for="province">استان</label>
                        <select name="province" onchange="loadCities()" id="province" class="form-control select2">
                            <option disabled selected>انتخاب استان</option>
                            @foreach($provinces as $province)
                                <option value="{{$province->id}}">{{$province->title}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mp-field">
                        <label for="city">شهر</label>
                        <select name="city" id="city" class="form-control select2">
                        </select>
                    </div>
                    <div class="mp-field">
                        <label for="pay_zip">کد پستی</label>
                        <div class="mp-input"><i class="fas fa-mail-bulk"></i>
                            <input type="text" id="pay_zip" name="zip_code" value="{{old('zip_code')}}" placeholder="کد پستی ۱۰ رقمی" class="form-control" inputmode="numeric" maxlength="10" dir="ltr">
                        </div>
                    </div>
                    <div class="mp-field mp-field--full">
                        <label for="pay_detail">آدرس کامل</label>
                        <textarea id="pay_detail" name="detail" rows="3" placeholder="آدرس: خیابان، کوچه ، پلاک، واحد" class="form-control">{{old('detail')}}</textarea>
                    </div>
                </div>
            </section>

            {{-- Notes --}}
            <section class="mp-pay-card">
                <h2 class="mp-pay-card__title"><span class="mp-pay-card__num">۳</span>توضیحات سفارش <small>(اختیاری)</small></h2>
                <textarea class="form-control" name="description" placeholder="توضیحات در مورد سفارش، برای مثال پیام تبریک و ..." rows="4" id="comment">{{old('description')}}</textarea>
            </section>
        </div>

        <aside class="mp-cart__summary">
            @if(optional($cart)->items && $cart->items->count() > 0)
                <div class="mp-summary mp-pay-items">
                    <div class="mp-summary__head">
                        <span>کالاهای سفارش</span>
                        <a href="{{asset('/cart')}}" class="mp-pay-items__edit"><i class="fas fa-pen"></i>ویرایش</a>
                    </div>
                    <ul class="mp-pay-items__list">
                        @foreach($cart->items as $item)
                            <li>
                                <span class="mp-pay-items__img">
                                    <img src="{{\App\Libraries\Helper::image(@$item->product->file->data->url)}}" alt="{{$item->product->name}}">
                                    @if($item->quantity > 1)<span class="mp-pay-items__qty">{{$item->quantity}}</span>@endif
                                </span>
                                <span class="mp-pay-items__name">{{$item->product->name}}{{$item->variant ? ' - '.$item->variant->title : ''}}</span>
                                <span class="mp-pay-items__price">{{number_format($item->amount)}} تومان</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mp-summary checkout-summary">
                <div class="mp-summary__head">
                    <span class="mp-pay-gateway-title"><span class="mp-pay-card__num">۴</span>انتخاب درگاه پرداخت</span>
                </div>
               
                <div class="mp-gateways radio-list">
                    <label class="mp-gateway payment-item">
                        <input type="radio" class="radio-input" checked name="gateway" value="aqayepardakht"/>
                        <span class="mp-gateway__check"><i class="fas fa-check"></i></span>
                        <span class="mp-gateway__text">
                            <strong>پرداخت امن آقای پرداخت</strong>
                            <small>پرداخت با کلیه کارت‌های عضو شتاب</small>
                        </span>
                        <a onclick="window.open('https://panel.aqayepardakht.ir/trustGateway/103070',null,'width=400, height=600, scrollbars=no, resizable=no')" href="javascript:void(0)" referrerpolicy="strict-origin-when-cross-origin" title="پرداخت امن آقای پرداخت">
                <img style="border-radius: 0px;margin-right: 10px;" src="https://cdn.aqayepardakht.ir/trustlogo/1.svg" alt="پرداخت امن آقای پرداخت"></a>
                    </label>
                </div>
                <div class="mp-gateways radio-list">
                    <label class="mp-gateway payment-item">
                        <input type="radio" class="radio-input" name="gateway" value="bitpay"/>
                        <span class="mp-gateway__check"><i class="fas fa-check"></i></span>
                        <span class="mp-gateway__text">
                            <strong>پرداخت امن بیت پی</strong>
                            <small>پرداخت با کلیه کارت‌های عضو شتاب</small>
                        </span>
                        <a class="mp-gateway__logo" onclick="window.open('https://bitpay.ir/certificate-366623-moboplus-shop.ir',null,'width=400, height=600, scrollbars=no, resizable=no')" href="javascript:void(0)">
                            <img src="{{asset('img/site/bitpay-trusted-logo.svg')}}" alt="بیت پی"></a>
                    </label>
                </div>

                @if(!empty($torobpay))
                <div class="mp-gateways radio-list">
                    <label class="mp-gateway payment-item">
                        <input type="radio" class="radio-input" name="gateway" value="torobpay"/>
                        <span class="mp-gateway__check"><i class="fas fa-check"></i></span>
                        <span class="mp-gateway__text">
                            <strong>{{ $torobpay['title_message'] ?? 'پرداخت اقساطی با ترب‌پی' }}</strong>
                            <small>{{ $torobpay['description'] ?? '' }}</small>
                        </span>
                        <span class="mp-gateway__logo">
                            <img src="{{ asset('img/site/torobpay-logo.png') }}" width="44" height="44" alt="ترب‌پی">
                        </span>
                    </label>
                </div>
                @endif
                <ul class="mp-summary__list">
                    @if(optional($cart)->discount > 0)
                        <li>
                            <span>جمع کالاها</span>
                            <span>{{number_format($cart->amount + $cart->discount)}} تومان</span>
                        </li>
                        <li class="mp-summary__discount">
                            <span>تخفیف</span>
                            <span>{{number_format($cart->discount)}} تومان</span>
                        </li>
                    @endif
                    <li>
                        <span><i class="fas fa-truck"></i> هزینه ارسال</span>
                        <span>{{$shipping > 0 ? number_format($shipping).' تومان' : 'رایگان'}}</span>
                    </li>
                </ul>
                <div class="mp-summary__payable">
                    <span>قابل پرداخت</span>
                    <span class="js-checkout-total">{{number_format(optional($cart)->amount + $shipping)}} تومان</span>
                </div>
                <button {{optional($cart)->amount == 0 ? 'disabled' : ''}} type="submit" class="mp-btn mp-btn--block mp-summary__cta"><i class="fas fa-lock"></i>پرداخت و ثبت سفارش</button>
                <a href="{{asset('/cart')}}" class="mp-pay__back"><i class="fas fa-arrow-right"></i>بازگشت به سبد خرید</a>
                <p class="mp-summary__note"><i class="fas fa-shield-alt"></i>پرداخت شما از طریق درگاه امن بانکی انجام می‌شود و اطلاعات کارت نزد {{config('setting.brand.name')}} ذخیره نمی‌شود.</p>
            </div>
        </aside>

    </form>
</main>

  <div id="addressModal" class="modal fade" role="dialog">
      <div class=" modal-dialog">

          <!-- Modal content-->
          <div class="col-xs-12 padding_x_0 modal-content">
              <div class="col-xs-12 modal-header">
                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                  <h4 class="modal-title">افزودن آدرس جدید</h4>
              </div>
              <div class="col-xs-12 padding_x_0 modal-body">
                  <div class="col-xs-12 padding_x_0">
                      <form action="/">
                          <div class="col-xs-6 form-group">
                              <label for="comment">عنوان آدرس:</label>
                              <input type="text" id="title" class="form-control"></input>
                              <span class="error" id="error-title"></span>
                          </div>
                          <div class="col-xs-6 form-group">
                              <label for="comment">کد پستی:</label>
                              <input type="text" id="zip_code" class="form-control"></input>
                              <span class="error" id="error-zip_code"></span>
                          </div>
                          <div class="col-xs-6 form-group">
                              <label for="comment">استان:</label>
                              <select name="province" onchange="loadCities()" id="province" class="form-control">
                                  <option disabled selected>انتخاب استان</option>
                                  @foreach($provinces as $province)
                                      <option value="{{$province->id}}">{{$province->title}}</option>
                                  @endforeach
                              </select>
                          </div>
                          <div class="col-xs-6 form-group">
                              <label for="comment">شهر:</label>
                              <select name="city" id="city1" class="form-control">

                              </select>
                              <span class="error" id="error-city"></span>
                          </div>
                          <div class="col-xs-12 form-group">
                              <label for="comment">آدرس:</label>
                              <textarea class="form-control" rows="5" id="detail"></textarea>
                              <span class="error" id="error-detail"></span>
                          </div>
                      </form>
                  </div>
              </div>
              <div class="col-xs-12 modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">بستن</button>
                  <button type="button" onclick="saveAddress()" class="btn custom_btn pull-right"><i class="fas fa-paper-plane"></i>ثبت</button>
              </div>
          </div>

      </div>
  </div>
@include('part.footer')
<script src="{{asset('bower_components/select2/js/select2.js')}}"></script>
  <script>
      function updateGatewayTotal() {
          var base = @json((int)($cart->amount + $shipping));
          document.querySelectorAll('.js-checkout-total').forEach(function (el) {
              el.textContent = base.toLocaleString('en-US') + ' تومان';
          });
      }
      document.querySelectorAll('input[name="gateway"]').forEach(function (input) {
          input.addEventListener('change', updateGatewayTotal);
      });
      window.addEventListener('pageshow', updateGatewayTotal);
      updateGatewayTotal();
      var url = '{{asset('')}}';
      $('.select2').select2({
          dir: 'rtl'
      });
  </script>

  <script src="{{asset('js/address.js')}}"></script>
</body>
</html>
