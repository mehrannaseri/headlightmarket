{{-- Special offers: a signal-yellow band with the products that have a running discount (set in the panel) --}}
@if($offers->isNotEmpty())
<section class="mp-section hl-offers" data-reveal aria-labelledby="hlOffersTitle">
    <div class="hl-offers__intro">
        <span class="hl-offers__icon" aria-hidden="true"><i class="fas fa-bolt"></i></span>
        <h2 class="hl-offers__title" id="hlOffersTitle">پیشنهاد <br>ویژه</h2>
        <p class="hl-offers__text">تخفیف‌های محدود روی چراغ و قطعات؛ تا تموم نشده</p>
        <a class="mp-btn hl-offers__all" href="{{route('offers')}}">مشاهده همه<i class="fas fa-arrow-left"></i></a>
        <div class="mp-section__nav">
            <button type="button" class="mp-nav-btn mp-nav-prev" aria-label="قبلی"><i class="fas fa-chevron-right"></i></button>
            <button type="button" class="mp-nav-btn mp-nav-next" aria-label="بعدی"><i class="fas fa-chevron-left"></i></button>
        </div>
    </div>
    <div class="swiper mp-swiper hl-offers__swiper">
        <div class="swiper-wrapper">
            @foreach($offers as $product)
                <div class="swiper-slide">
                    @include('part.product-card', ['product' => $product])
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
