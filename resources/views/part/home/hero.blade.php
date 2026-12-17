{{-- Home hero: a slider whose first slide is the shop intro (copy + car photo) and the rest are the slides uploaded
     in the panel (banners of type "slide", 1920×580), each linking to its product or category. Started by the script
     at the bottom of index.blade.php. The perks strip overlaps its bottom edge (see index.blade.php). --}}
@php
    $heroModels = $finderBrands->sum(function($brand){ return $brand->models->count(); });
    $heroSlides = $sliders ?? collect();
@endphp
<section class="hl-hero" aria-labelledby="hlHeroTitle">
    <div class="swiper hl-hero__slider" data-hl-hero>
        <div class="swiper-wrapper">
            {{-- the shop intro --}}
            <div class="swiper-slide">
                <div class="hl-hero__inner">
                    <div class="hl-hero__copy">
                        <span class="hl-hero__eyebrow"><i></i>{{config('setting.brand.tagline')}}</span>
                        <h2 class="hl-hero__title" id="hlHeroTitle">
                            نورِ درست،
                            <span>برای خودروی تو</span>
                        </h2>
                        <p class="hl-hero__text">
                            چراغ جلو و عقب، کاسه چراغ، طلق، مه‌شکن و لامپ‌های LED و زنون برای خودروهای داخلی و خارجی؛
                            اورجینال، با ضمانت اصالت و ارسال سریع به سراسر ایران.
                        </p>
                        <div class="hl-hero__actions">
                            <a class="mp-btn mp-btn--accent hl-btn-lg" href="{{route('shop')}}"><i class="fas fa-bolt"></i>مشاهده محصولات</a>
                            <a class="mp-btn hl-btn-glass hl-btn-lg" href="https://api.whatsapp.com/send?phone={{config('setting.whatsapp')}}" target="_blank" rel="noopener">
                                <i class="fab fa-whatsapp"></i>مشاوره رایگان
                            </a>
                        </div>
                        <ul class="hl-hero__stats">
                            @if($heroModels)
                                <li><strong>{{number_format($heroModels)}}+</strong><span>مدل خودرو</span></li>
                            @endif
                            <li><strong><i class="fas fa-shield-alt"></i></strong><span>ضمانت اصالت کالا</span></li>
                            <li><strong><i class="fas fa-shipping-fast"></i></strong><span>ارسال به سراسر کشور</span></li>
                        </ul>
                    </div>

                    <div class="hl-hero__visual" aria-hidden="true">
                        <img class="hl-hero__car" src="https://headlightmarketsanandaj.ir/img/media-generation-hero-car-0-106b4e9b-7f16-46bd-8890-4534c3cb-2.jpg" alt="خودرو با چراغ LED در نمایشگاه روشن" loading="eager">
                        <div class="hl-hero__tag hl-hero__tag--a"><strong>LED</strong><small>نور سفید و پرقدرت</small></div>
                        <div class="hl-hero__tag hl-hero__tag--b"><strong>زنون</strong><small>دید بیشتر در شب</small></div>
                    </div>
                </div>
            </div>

            {{-- the panel slides --}}
            @foreach($heroSlides as $slide)
                <div class="swiper-slide hl-hero__banner">
                    <a href="{{\App\Libraries\Helper::morphLink($slide->file->model)}}">
                        <img src="{{\App\Libraries\Helper::image($slide->file->url)}}" alt="{{$slide->alternate}}" width="1920" height="580" loading="lazy" decoding="async">
                    </a>
                </div>
            @endforeach
        </div>
    </div>
    @if(count($heroSlides))
        <div class="hl-hero__dots"></div>
    @endif
</section>
