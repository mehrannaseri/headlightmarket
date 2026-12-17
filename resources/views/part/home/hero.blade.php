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
