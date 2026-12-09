{{-- Home hero: a carbon stage with a projector headlight (pure CSS: halo ring, chrome bezel, lens, beam and an
     amber sequential indicator). The vehicle finder card overlaps its bottom edge (see index.blade.php). --}}
@php
    $heroModels = $finderBrands->sum(function($brand){ return $brand->models->count(); });
@endphp
<section class="hl-hero" aria-labelledby="hlHeroTitle">
    <div class="hl-hero__stage" aria-hidden="true">
        <span class="hl-hero__word">LIGHT</span>
        <span class="hl-hero__floor"></span>
    </div>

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
                <a class="mp-btn mp-btn--accent hl-btn-lg" href="#hlCats"><i class="fas fa-bolt"></i>مشاهده محصولات</a>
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
            @php($quickCategories = $finderCategories->filter(function($category){ return $category->metaTag; })->take(5))
            @if($quickCategories->isNotEmpty())
                <div class="hl-hero__quick">
                    <span>جستجوی پرطرفدار:</span>
                    @foreach($quickCategories as $category)
                        <a href="{{\App\Libraries\Helper::link($category)}}">{{$category->title}}</a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="hl-hero__visual" aria-hidden="true">
            <span class="hl-beam"></span>
            <div class="hl-lamp">
                <span class="hl-lamp__housing"></span>
                <span class="hl-lamp__halo"></span>
                <span class="hl-lamp__bezel">
                    <span class="hl-lamp__glass"><i class="hl-lamp__core"></i></span>
                </span>
                <span class="hl-lamp__signal"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span>
            </div>
            <div class="hl-hero__tag hl-hero__tag--a"><strong>LED</strong><small>نور سفید و پرقدرت</small></div>
            <div class="hl-hero__tag hl-hero__tag--b"><strong>زنون</strong><small>دید بیشتر در شب</small></div>
        </div>
    </div>
</section>
