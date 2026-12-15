<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    {!! \App\Libraries\Seo::metaTag(get_class($product), $product->id, $product) !!}
    @include('part.head')
    {!! \App\Libraries\Helper::faq($product) !!}
    {!! $product_schema !!}
    {!! \App\Libraries\SchemaGenerator::breadCrumb($product) !!}
    <link rel="stylesheet" href="{{asset('css/ratyo.css')}}">
    <link rel="stylesheet" href="{{asset('css/swiper-bundle.min.css')}}"/>
    <link rel="stylesheet" href="{{asset('css/satisfaction.css')}}">
    <link rel="stylesheet" href="{{asset('css/listing-2026.css?v=hl2')}}">
    <link rel="stylesheet" href="{{asset('css/home-2026.css?v=hl6')}}">
    <link rel="stylesheet" href="{{asset('css/pdp-2026.css?v=hl8')}}">
</head>
<body class="mp-pdp-page">
@include('part.header')
<?php
$online_pay = $product->categories[0]->online_pay;
$faqs = \App\Libraries\Helper::ShowFaq($product);
$has_countdown = $product->discount && $product->discount->expire_at && \Carbon\Carbon::parse($product->discount->expire_at)->isFuture();
?>
{!! \App\Libraries\SchemaGenerator::faq($faqs) !!}
<main class="mp-pdp">
    <nav class="mp-plp__crumbs">@include('part.breadcrumb', ['model' => $product])</nav>

    {{-- ============ Top: gallery / info / buy box ============ --}}
    <section class="mp-pdp__top">

        {{-- Gallery --}}
        <div class="mp-pdp__gallery">
            <?php
            $gallery = collect($originals)->filter(function($f){ return $f && $f->url; })->values();
            ?>
            <section class="mp-gallery" id="mpGallery">
                <div class="mp-gallery__stage">
                    <div class="swiper mp-gallery__main" dir="rtl">
                        <div class="swiper-wrapper">
                            @forelse($gallery as $i => $file)
                                <div class="swiper-slide">
                                    <button type="button" class="mp-gallery__frame" data-index="{{$i}}" aria-label="نمایش تصویر {{$i + 1}} در اندازه بزرگ">
                                        <img src="{{\App\Libraries\Helper::image($file->url)}}" alt="{{$product->name}}" width="600" height="600" {{$i == 0 ? 'id=wide_img_top fetchpriority=high' : 'loading=lazy'}} draggable="false">
                                    </button>
                                </div>
                            @empty
                                <div class="swiper-slide">
                                    <span class="mp-gallery__frame"><img src="{{\App\Libraries\Helper::image(null)}}" alt="{{$product->name}}" id="wide_img_top"></span>
                                </div>
                            @endforelse
                        </div>
                    </div>
                    @if($product->quantity == 0)
                        <span class="mp-badge mp-badge--muted">ناموجود</span>
                    @elseif($product->discount)
                        <span class="mp-badge mp-badge--off">{{'%'.$product->discount->value}} تخفیف</span>
                    @endif
                    @if($gallery->count() > 0)
                        <button type="button" class="mp-gallery__expand" aria-label="نمایش تمام صفحه"><i class="fas fa-expand"></i></button>
                    @endif
                    @if($gallery->count() > 1)
                        <span class="mp-gallery__counter"><b class="mp-gallery__current">1</b> / {{$gallery->count()}}</span>
                    @endif
                    <span class="mp-gallery__hint"><i class="fas fa-search-plus"></i><span class="mp-gallery__hint-desk">برای بزرگنمایی نشانگر را روی تصویر ببرید</span><span class="mp-gallery__hint-touch">برای بزرگنمایی روی تصویر بزنید</span></span>
                </div>
                @if($gallery->count() > 1)
                    <div class="mp-gallery__thumbs">
                        @foreach($gallery as $i => $file)
                            <button type="button" class="mp-gallery__thumb {{$i == 0 ? 'is-active' : ''}}" data-index="{{$i}}" aria-label="تصویر {{$i + 1}}">
                                <img src="{{\App\Libraries\Helper::image($file->url)}}" alt="{{$product->name}} - تصویر {{$i + 1}}" width="72" height="72" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- full-screen viewer --}}
            @if($gallery->count() > 0)
                <div class="mp-lightbox" id="mpLightbox" role="dialog" aria-modal="true" aria-label="تصاویر {{$product->name}}">
                    <div class="mp-lightbox__bar">
                        <span class="mp-lightbox__title">{{$product->name}}</span>
                        <span class="mp-lightbox__count"><b class="mp-lightbox__current">1</b> / {{$gallery->count()}}</span>
                        <button type="button" class="mp-lightbox__btn mp-lightbox__zoom" aria-label="بزرگنمایی"><i class="fas fa-search-plus"></i></button>
                        <button type="button" class="mp-lightbox__btn mp-lightbox__close" aria-label="بستن"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="swiper mp-lightbox__swiper" dir="rtl">
                        <div class="swiper-wrapper">
                            @foreach($gallery as $file)
                                <div class="swiper-slide">
                                    <div class="swiper-zoom-container"><img src="{{\App\Libraries\Helper::image($file->url)}}" alt="{{$product->name}}" loading="lazy"></div>
                                </div>
                            @endforeach
                        </div>
                        @if($gallery->count() > 1)
                            <button type="button" class="mp-lightbox__nav mp-lightbox__prev" aria-label="قبلی"><i class="fas fa-chevron-right"></i></button>
                            <button type="button" class="mp-lightbox__nav mp-lightbox__next" aria-label="بعدی"><i class="fas fa-chevron-left"></i></button>
                        @endif
                    </div>
                    @if($gallery->count() > 1)
                        <div class="mp-lightbox__thumbs">
                            @foreach($gallery as $i => $file)
                                <button type="button" class="mp-gallery__thumb {{$i == 0 ? 'is-active' : ''}}" data-index="{{$i}}"><img src="{{\App\Libraries\Helper::image($file->url)}}" alt="{{$product->name}} - تصویر {{$i + 1}}" loading="lazy"></button>
                            @endforeach
                        </div>
                    @endif
                    <p class="mp-lightbox__help">برای بزرگنمایی دو بار ضربه بزنید یا با دو انگشت بزرگ کنید</p>
                </div>
            @endif
        </div>

        {{-- Info --}}
        <div class="mp-pdp__info">
            <div class="mp-pdp__meta">
                @if($brand)
                    <span class="mp-pill mp-pill--brand"><i class="fas fa-certificate"></i>{{$brand}}</span>
                @endif
                @foreach($product->categories as $index => $category)
                    <a class="mp-pill" href="{{\App\Libraries\Helper::link($category)}}">{{$category->title}}</a>
                @endforeach
            </div>

            <h1 class="mp-pdp__title">{{$product->name}}</h1>
            @if($product->model)
                <div class="mp-pdp__model">{{$product->model}}</div>
            @endif

            <div class="mp-pdp__rating rate_box">
                <div id="rateYo"></div>
                <span class="mp-pdp__rating-count">(مجموع <span id="rate_count">{{$rates['count']}}</span> امتیاز)</span>
            </div>

            <?php
            $fitModels = $product->carModels->filter(function($model){ return $model->status && optional($model->brand)->status; })
                ->sortBy(function($model){ return [$model->brand->position, $model->brand->id, $model->position, $model->id]; });
            ?>
            @if($fitModels->isNotEmpty())
                <div class="mp-fitment">
                    <p class="mp-pdp__subtitle"><i class="fas fa-car-side"></i>مناسب برای خودروهای</p>
                    <div class="hl-chips">
                        @foreach($fitModels as $carModel)
                            <a class="hl-chip" href="{{route('finder', ['brand' => $carModel->car_brand_id, 'model' => $carModel->id])}}">{{$carModel->name}}</a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($product->detail)
                <div class="mp-pdp__features">
                    <p class="mp-pdp__subtitle">ویژگی‌های کالا</p>
                    <div class="mp-prose mp-pdp__detail">{!! $product->detail !!}</div>
                </div>
            @endif

            <div class="mp-pdp__share share">
                <span class="mp-pdp__share-label"><i class="fas fa-share-alt"></i>اشتراک گذاری</span>
                <a target="_blank" title="اشتراک گذاری در تلگرام" rel="nofollow" href="https://telegram.me/share/url?url={{url()->current()}}&text={{$product->name}}" class="telegram"><i class="fab fa-telegram-plane"></i></a>
                <a target="_blank" title="اشتراک گذاری در واتس آپ" rel="nofollow" href="https://wa.me?text={{url()->current()}}" class="whatsapp"><i class="fab fa-whatsapp"></i></a>
                <a target="_blank" title="اشتراک گذاری در توییتر" rel="nofollow" href="http://twitter.com/share?url={{url()->current()}}&text={{$product->name}}{{sizeof($product->tags) > 0 ? '&hashtags='.implode(',', $product->tags->pluck('title')->toArray()) : ''}}" class="twitter"><i class="fab fa-twitter"></i></a>
                <a target="_blank" title="اشتراک گذاری در فیسبوک" rel="nofollow" href="https://www.facebook.com/sharer/sharer.php?u={{url()->current()}}" class="facebook"><i class="fab fa-facebook-f"></i></a>
                <a target="_blank" title="اشتراک گذاری در لینکدین" rel="nofollow" href="http://www.linkedin.com/shareArticle?mini=true&url={{url()->current()}}&title={{$product->name}}&source={{env('APP_URL')}}" class="linkedin"><i class="fab fa-linkedin-in"></i></a>
            </div>

            @if(sizeof($product->tags) > 0)
                <div class="mp-pdp__tags">
                    @foreach($product->tags as $tag)
                        <a class="tag_item mp-tag" rel="tag" href="{{\App\Libraries\Helper::link($tag)}}"># {{$tag->title}}</a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Buy box --}}
        <aside class="mp-pdp__buy" id="mpBuyBox">
            <div class="mp-buy">
                <div class="mp-buy__status">
                    @if($product->quantity > 0)
                        <span class="mp-status mp-status--ok"><i class="fas fa-check-circle"></i>آماده ارسال</span>
                    @else
                        <span class="mp-status mp-status--off"><i class="fas fa-times-circle"></i>ناموجود</span>
                    @endif
                    <span class="mp-buy__seller"><i class="fas fa-store"></i>فروشگاه {{config('setting.brand.name')}}</span>
                </div>

                @if($product->isVariable())
                    @include('part.variant-picker', ['product' => $product])
                @endif

                <div class="mp-buy__price">
                    {!! \App\Libraries\Helper::priceDetail($product) !!}
                </div>
                @if($online_pay && $product->quantity > 0 && \App\Models\PaymentGateway::isActive('torobpay'))
                    <div class="mp-product-installments" id="torobpayProductOffer" hidden
                         data-url="{{ route('product.torobpay-offer', ['id' => $product->id]) }}"
                         data-variable="{{ $product->isVariable() ? '1' : '0' }}" aria-live="polite">
                        <div class="mp-product-installments__header">
                            <div class="mp-product-installments__brand">
                                <span class="mp-product-installments__logo"><img src="{{ asset('img/site/torobpay-logo.png') }}" width="30" height="30" alt=""></span>
                                <div><strong>خرید قسطی با ترب‌پی</strong><span>پرداخت در ۴ قسط با ترب‌پی</span></div>
                            </div>
                            <span class="mp-product-installments__tag">۴ قسط</span>
                        </div>
                        <div class="mp-product-installments__prices">
                                                        <div><span>قیمت کالا (نقدی و اقساطی)</span><strong class="mp-product-installments__total"></strong></div>
                        </div>
                        <div class="mp-product-installments__caption">برآورد ۴ قسط برای یک عدد کالا، بدون هزینه ارسال</div>
                        <div class="mp-product-installments__list"></div>
                        <div class="mp-product-installments__footer">
                            <small>هزینه ارسال در مرحله پرداخت اضافه می‌شود. مبلغ قطعی اقساط و سررسیدها در ترب‌پی مشخص می‌شود.</small>
                        </div>
                    </div>
                    <script src="{{ asset('js/torobpay-product.js?v=7') }}" defer></script>
                @endif
                @if(!is_null($product->price) && ! $online_pay)
                    <div class="mp-buy__updated">
                        <span class="custom_label">تاریخ بروزرسانی قیمت: </span>
                        <span>{{\Morilog\Jalali\Jalalian::fromDateTime($product->price->start_at)->format('Y/m/d')}}</span>
                    </div>
                @endif

                @if($has_countdown)
                    <div class="detail-discount-countdown mp-buy__countdown" data-expire="{{ \Carbon\Carbon::parse($product->discount->expire_at)->timestamp }}">
                        <span class="detail-countdown-label"><i class="fas fa-bolt"></i>پایان تخفیف</span>
                        <div class="detail-countdown-timer">
                            <div class="detail-countdown-block"><span class="detail-cd-num detail-cd-days">--</span><span class="detail-cd-unit">روز</span></div>
                            <div class="detail-countdown-block"><span class="detail-cd-num detail-cd-hours">--</span><span class="detail-cd-unit">ساعت</span></div>
                            <div class="detail-countdown-block"><span class="detail-cd-num detail-cd-mins">--</span><span class="detail-cd-unit">دقیقه</span></div>
                            <div class="detail-countdown-block"><span class="detail-cd-num detail-cd-secs">--</span><span class="detail-cd-unit">ثانیه</span></div>
                        </div>
                    </div>
                @endif

                @if(! $online_pay)
                    <div class="mp-alert mp-alert--warn">
                        <i class="fas fa-info-circle"></i> <span>با توجه به نوسانات ارز، برای اطلاع دقیق از قیمت <strong>{{$product->name}}</strong> با کارشناسان {{config('setting.brand.name')}} تماس بگیرید!</span>
                    </div>
                @else
                    <div class="mp-alert mp-alert--info">
                        <i class="fas fa-truck"></i> <span>هزینه ارسال ثابت {{number_format(config('setting.shipping_cost'))}} تومان</span>
                    </div>
                @endif

                <div class="mp-buy__actions">
                    @if(! $online_pay)
                        <div class="d_inline mp-buy__toggle">
                            <button type="button" class="btn toggle_btn product_btn mp-btn mp-btn--block" id="online_buy" onclick="toggle('online_buy'),scrollToMe(event)"><i class="fas fa-user-tie"></i>درخواست مشاوره رایگان</button>
                            <div class="toggle_box online_buy mp-popover">
                                <span class="mp-popover__title">مشخصات خود را وارد کنید</span>
                                <form action="/#" id="online_buy_form">
                                    <input type="hidden" id="product" value="{{$product->id * 10}}">
                                    <div class="form-group">
                                        <label for="name">نام و نام خانوادگی:</label>
                                        <input type="text" class="form-control" id="name">
                                    </div>
                                    <div class="form-group">
                                        <label for="mobile">شماره تماس:</label>
                                        <input type="text" class="form-control" onkeypress="return check_number(event,this.id)" id="mobile">
                                    </div>
                                    <div class="form-group">
                                        <label for="city">شهر:</label>
                                        <input type="text" class="form-control" id="city">
                                    </div>
                                    <button id="buy_online_btn" type="button" onclick="OnlineBuy()" class="btn custom_btn green mp-btn--block"><i class="fas fa-paper-plane"></i>ثبت درخواست</button>
                                </form>
                            </div>
                        </div>
                        <div class="d_inline mp-buy__toggle">
                            <button type="button" class="btn toggle_btn product_btn custom_btn mp-btn--ghost mp-btn--block" id="call_buy" onclick="toggle('call_buy'),scrollToMe(event)"><i class="fas fa-phone-alt"></i>خرید تلفنی</button>
                            <div class="toggle_box call_buy mp-popover">
                                <span class="mp-popover__title">با کارشناسان ما تماس بگیرید</span>
                                @foreach($supporters as $support)
                                    <span class="mp-popover__item">
                                        <a onclick="eventCollector('call-btn-detail-page-{{$product->id}}', '{{$support->mobile}}')" href="javascript:void(0)">{{$support->name}}</a>
                                        <a onclick="eventCollector('call-btn-detail-page-{{$product->id}}', '{{$support->mobile}}')" href="javascript:void(0)" class="mp-popover__phone">{{$support->mobile}}</a>
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <span style="display: {{$product->quantity < 3 ? 'block' : 'none'}}" id="quantity_text" class="red quantity mp-buy__stock {{$product->quantity == 0 ? 'outofstock' : ''}}">{{$product->quantity ? "$product->quantity عدد در انبار" : "ناموجود"}}</span>
                        @if(filled($product->warranty))
                            <div class="mp-buy__warranty">
                                <i class="fas fa-shield-alt"></i>
                                <span>{!! nl2br(e($product->warranty)) !!}</span>
                            </div>
                        @endif
                        @if($product->quantity > 0)
                            <div class="mp-buy__row">
                                <div class="select_number mp-stepper">
                                    <button type="button" onclick="addNum('1')" class="btn" aria-label="افزایش"><i class="fas fa-plus"></i></button>
                                    <input type="text" name="" value="1" id="cartNum" min="1" max="{{$product->quantity}}" aria-label="تعداد">
                                    <button type="button" onclick="addNum('-1')" class="btn" aria-label="کاهش"><i class="fas fa-minus"></i></button>
                                </div>
                                <button type="button" id="addToCartBTN" onclick="addToCart({{($product->id*15)+8}}, {{$product->isVariable() ? 'true' : 'false'}})" class="btn mp-btn mp-buy__add"><i class="fas fa-shopping-bag"></i> افزودن به سبد خرید</button>
                            </div>
                        @else
                            <button type="button" class="btn mp-btn mp-btn--disabled mp-btn--block" disabled><i class="far fa-bell"></i>فعلا موجود نیست</button>
                        @endif
                    @endif
                </div>

                <ul class="mp-buy__perks">
                    <li><i class="fas fa-shield-alt"></i>ضمانت اصل بودن کالا</li>
                    <li><i class="fas fa-undo-alt"></i>ضمانت بازگشت کالا</li>
                    <li><i class="fas fa-shipping-fast"></i>ارسال فوری</li>
                </ul>
            </div>

            @if(! $online_pay AND sizeof($supporters) > 0)
                <div class="mp-buy mp-buy--support Guide">
                    <span class="mp-pdp__subtitle">مشاوره و راهنمایی</span>
                    @foreach($supporters as $support)
                        <span class="mp-support">
                            <span class="mp-support__avatar"><i class="fas fa-headset"></i></span>
                            <span>{{$support->name}}<br>
                                <a onclick="eventCollector('call-btn-detail-page-side-{{$product->id}}', '{{$support->mobile}}')" href="javascript:void(0)">{{$support->mobile}}</a>
                            </span>
                        </span>
                    @endforeach
                </div>
            @endif
        </aside>
    </section>

    {{-- ============ Guarantees ============ --}}
    <section class="mp-pdp__guarantees">
        <div class="mp-guarantee"><img src="{{asset('js/images/icons/payment-terms.svg')}}" alt="تضمین عودت وجه"><span>تضمین عودت وجه</span></div>
        <div class="mp-guarantee"><img src="{{asset('js/images/icons/origin-guarantee.svg')}}" alt="ضمانت اصل بودن کالا"><span>ضمانت اصل بودن کالا</span></div>
        <div class="mp-guarantee"><img src="{{asset('js/images/icons/return-policy.svg')}}" alt="ضمانت بازگشت کالا در صورت معیوب بودن"><span>ضمانت بازگشت کالا</span></div>
        <div class="mp-guarantee"><img src="{{asset('js/images/icons/delivery.svg')}}" alt="ارسال فوری"><span>ارسال فوری</span></div>
        <div class="mp-guarantee"><img src="{{asset('js/images/icons/contact-us.svg')}}" alt="پشتیبانی تخصصی"><span>پشتیبانی ۲۴ ساعته</span></div>
    </section>

    {{-- ============ Related products ============ --}}
    @if(sizeof($related_products))
        <section class="mp-section mp-section--products mp-pdp__related">
            <header class="mp-section__head">
                <h2 class="mp-section__title">محصولات مشابه</h2>
                <div class="mp-section__nav">
                    <button type="button" class="mp-nav-btn mp-nav-prev" aria-label="قبلی"><i class="fas fa-chevron-right"></i></button>
                    <button type="button" class="mp-nav-btn mp-nav-next" aria-label="بعدی"><i class="fas fa-chevron-left"></i></button>
                </div>
            </header>
            <div class="swiper mp-swiper">
                <div class="swiper-wrapper">
                    @include('part.card', ['size' => 'swiper-slide', 'products' => $related_products])
                </div>
            </div>
        </section>
    @endif

    {{-- ============ Section nav + content ============ --}}
    <nav class="mp-tabs" id="mpTabs">
        @if($product->advantage)
            <a href="#description" id="tab_description" class="mp-tabs__link"><i class="fas fa-glasses"></i>نقد و بررسی</a>
        @endif
        <a href="#specific" id="tab_specific" class="mp-tabs__link"><i class="fas fa-list"></i>مشخصات</a>
        <a href="#satisfaction" id="tab_satisfaction" class="mp-tabs__link"><i class="far fa-comments"></i>دیدگاه‌ها<span class="mp-tabs__count">{{sizeof($satisfactions)}}</span></a>
        <a href="#comment-tab" id="tab_comment" class="mp-tabs__link"><i class="far fa-question-circle"></i>پرسش‌ها<span class="mp-tabs__count">{{$product->active_comments->count()}}</span></a>
        @if(sizeof($faqs) > 0)
            <a href="#faq" class="mp-tabs__link"><i class="far fa-lightbulb"></i>سوالات متداول</a>
        @endif
    </nav>

    <div class="mp-pdp__content">
        @if($product->advantage)
            <section id="description" class="mp-block">
                <h2 class="mp-plp__section-title">نقد و بررسی</h2>
                <div class="mp-prose product_description table-responsive">
                    <?php
                    $toc = new \App\Libraries\Toc($product->advantage->explain);
                    echo $toc->getPostWithToc();
                    ?>
                </div>
            </section>
        @endif

        <section id="specific" class="mp-block">
            <h2 class="mp-plp__section-title">مشخصات</h2>
            @if(sizeof($values) > 0 || $specifications->isNotEmpty())
                @if(sizeof($values) > 0)
                    <dl class="mp-specs">
                        @foreach($values as $key => $value)
                            <div class="mp-specs__row">
                                <dt>{{$key}}</dt>
                                <dd>{{$value}}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endif
                @foreach($specifications as $group => $rows)
                    <h3 class="mp-specs__group">{{$group}}</h3>
                    <dl class="mp-specs">
                        @foreach($rows as $spec)
                            <div class="mp-specs__row">
                                <dt>{{$spec->key}}</dt>
                                <dd>{{$spec->value}}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endforeach
            @else
                <p class="mp-block__empty"><i class="far fa-file-alt"></i>مشخصاتی برای این کالا ثبت نشده است.</p>
            @endif
        </section>

        <section id="satisfaction" class="mp-block">
            <h2 class="mp-plp__section-title">دیدگاه خریداران</h2>
            @if(sizeof($satisfactions) > 0)
                <div class="mp-reviews">
                    @foreach($satisfactions as $satisfaction)
                        <?php
                        $suggest = [
                            'class' => $satisfaction->suggest_buying === 1 ? 'yes' : ($satisfaction->suggest_buying === 0 ? 'no' : ''),
                            'text' => $satisfaction->suggest_buying === 1 ? 'پیشنهاد می‌کنم' : ($satisfaction->suggest_buying === 0 ? 'پیشنهاد نمی‌کنم' : 'مطمئن نیستم'),
                            'icon' => $satisfaction->suggest_buying === 1 ? 'fa-thumbs-up' : ($satisfaction->suggest_buying === 0 ? 'fa-thumbs-down' : 'fa-question-circle'),
                            'bar' => $satisfaction->satisfaction_percentage <= 25 ? 'negative' : ($satisfaction->satisfaction_percentage > 25 && $satisfaction->satisfaction_percentage <= 50  ? 'neutral' : 'positive'),
                        ];
                        ?>
                        <article class="review mp-review">
                            <div class="review-header">
                                <span class="mp-review__avatar">{{mb_substr($satisfaction->order->customer['name'] ?? '?', 0, 1)}}</span>
                                <div class="user-info">
                                    <span class="mp-review__name">{{$satisfaction->order->customer['name']}}</span>
                                    <span class="mp-review__date">{{$satisfaction->created_at->diffForHumans()}}</span>
                                </div>
                                <span class="badge">خریدار</span>
                            </div>
                            <div class="review-footer">
                                <div class="recommendation {{$suggest['class']}}">
                                    <i class="fas {{$suggest['icon']}}"></i>
                                    <span>{{$suggest['text']}}</span>
                                </div>
                            </div>
                            <div class="review-body">
                                <p>{{$satisfaction->description}}</p>
                            </div>
                            <div class="rating-item">
                                <div class="rating-text">{{$satisfaction->satisfaction_percentage}}% رضایت از خرید</div>
                                <div class="rating-bar">
                                    <span style="width: {{$satisfaction->satisfaction_percentage}}%" class="{{$suggest['bar']}}"></span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="mp-block__empty"><i class="far fa-comments"></i>هنوز دیدگاهی از خریداران این کالا ثبت نشده است.</p>
            @endif
        </section>

        <section id="comment-tab" class="mp-block mp-qa">
            <h2 class="mp-plp__section-title">پرسش‌ و پاسخ کاربران</h2>
            @if($product->active_comments->count() == 0)
                <p class="mp-block__empty"><i class="far fa-question-circle"></i>اولین نفری باشید که درباره این کالا سوال می‌پرسد.</p>
            @endif
            @include('part.comment', ['comments' => $product->active_comments])
            @include('part.add_comment', ['model' => get_class($product), 'model_id' => $product->id])
        </section>

        @if(sizeof($faqs) > 0)
            <section id="faq" class="mp-block">
                <h2 class="mp-plp__section-title">سوالات متداول</h2>
                <div class="mp-faq" id="accordion">
                    @foreach($faqs as $i => $faq)
                        <details class="mp-faq__item" {{$i == 0 ? 'open' : ''}}>
                            <summary class="mp-faq__q">{{$faq['question']}}</summary>
                            <div class="mp-faq__a"><p>{!! $faq['answer'] !!}</p></div>
                        </details>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</main>

{{-- Mobile sticky buy bar --}}
@if($online_pay AND $product->quantity > 0)
    <div class="mp-buybar" id="mpBuyBar">
        <div class="mp-buybar__price mp-card__price">@include('part.price', ['product' => $product])</div>
        <button type="button" class="mp-btn mp-buybar__btn" onclick="document.getElementById('addToCartBTN').click()">
            <i class="fas fa-shopping-bag"></i>افزودن به سبد
        </button>
    </div>
@endif

@include('part.footer')
<script src="{{asset('js/ratyo.js')}}"></script>
<script src="{{asset('js/comment.js')}}"></script>
<script src="{{asset('js/swiper-bundle.min.js')}}"></script>
<script src="{{asset('js/product-gallery.js?v=1.0')}}"></script>

<script>
    // related products slider (same as the home sections)
    document.querySelectorAll('.mp-pdp__related').forEach(function (section) {
        new Swiper(section.querySelector('.mp-swiper'), {
            rtl: true,
            slidesPerView: 2.5,
            spaceBetween: 10,
            watchOverflow: true,
            grabCursor: true,
            navigation: {
                nextEl: section.querySelector('.mp-nav-next'),
                prevEl: section.querySelector('.mp-nav-prev'),
                disabledClass: 'is-disabled'
            },
            breakpoints: {
                768:  { slidesPerView: 3.5, spaceBetween: 14 },
                1024: { slidesPerView: 4.5, spaceBetween: 18 }
            }
        });
    });

    // section nav: smooth scroll below the sticky header + highlight the section in view
    (function () {
        var nav = document.getElementById('mpTabs');
        if (!nav) return;
        var links = Array.prototype.slice.call(nav.querySelectorAll('.mp-tabs__link'));
        function offset() {
            var header = document.getElementById('mpHeader');
            return (header ? header.getBoundingClientRect().bottom : 0) + nav.offsetHeight + 12;
        }
        links.forEach(function (link) {
            link.addEventListener('click', function (e) {
                var target = document.querySelector(link.getAttribute('href'));
                if (!target) return;
                e.preventDefault();
                window.scrollTo({top: target.getBoundingClientRect().top + window.pageYOffset - offset(), behavior: 'smooth'});
            });
        });
        var ticking = false;
        function spy() {
            var y = offset() + 20, current = links[0];
            links.forEach(function (link) {
                var t = document.querySelector(link.getAttribute('href'));
                if (t && t.getBoundingClientRect().top <= y) current = link;
            });
            links.forEach(function (l) { l.classList.toggle('is-active', l === current); });
            ticking = false;
        }
        window.addEventListener('scroll', function () {
            if (!ticking) { ticking = true; requestAnimationFrame(spy); }
        }, {passive: true});
        spy();
    })();

    // mobile buy bar: only while the main buy box is out of view
    (function () {
        var bar = document.getElementById('mpBuyBar'), box = document.getElementById('mpBuyBox');
        if (!bar || !box || !('IntersectionObserver' in window)) return;
        new IntersectionObserver(function (entries) {
            bar.classList.toggle('is-visible', !entries[0].isIntersecting && entries[0].boundingClientRect.top < 0);
        }).observe(box);
    })();
</script>
<script>
    var rateAverage = parseFloat('{{$rates['sum'] ?? 0}}');
    var url = '{{asset('')}}';
    var id = '{{$product->id}}';
    var Productquantity = '{{$product->quantity}}';
</script>
<script src="{{asset('js/product_detail.js')}}?v=2"></script>
<script src="{{asset('js/cart.js')}}?v=3"></script>
<script src="{{asset('js/variants.js')}}?v=2"></script>
<script>
(function () {
    function pad(n) { return n < 10 ? '0' + n : n; }

    function updateDetailCountdown(el) {
        var expire = parseInt(el.getAttribute('data-expire'), 10) * 1000;
        var diff = expire - Date.now();
        if (diff <= 0) { el.style.display = 'none'; return false; }
        el.querySelector('.detail-cd-days').textContent  = pad(Math.floor(diff / 86400000));
        el.querySelector('.detail-cd-hours').textContent = pad(Math.floor((diff % 86400000) / 3600000));
        el.querySelector('.detail-cd-mins').textContent  = pad(Math.floor((diff % 3600000) / 60000));
        el.querySelector('.detail-cd-secs').textContent  = pad(Math.floor((diff % 60000) / 1000));
        return true;
    }

    function initDetailCountdown() {
        var el = document.querySelector('.detail-discount-countdown');
        if (!el) return;
        updateDetailCountdown(el);
        setInterval(function () { updateDetailCountdown(el); }, 1000);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initDetailCountdown);
    } else {
        initDetailCountdown();
    }
})();
</script>
</body>
</html>
