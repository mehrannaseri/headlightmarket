{{-- Home hero: the slides uploaded in the panel (banners of type "slide", 1920×580), each linking to its product or
     category, in a rounded frame on the page grid; the perks strip overlaps its bottom edge, as on Moboplus (see
     index.blade.php). Started by the script at the bottom of index.blade.php. No slides: no hero. --}}
@php($heroSlides = $sliders ?? collect())
@if(count($heroSlides))
<section class="hl-hero" aria-label="اسلایدر">
    <div class="swiper hl-hero__slider" data-hl-hero>
        <div class="swiper-wrapper">
            @foreach($heroSlides as $slide)
                <div class="swiper-slide hl-hero__banner">
                    <a href="{{\App\Libraries\Helper::morphLink($slide->file->model)}}">
                        {{-- the first slide is the top of the page: load it right away --}}
                        <img src="{{\App\Libraries\Helper::image($slide->file->url)}}" alt="{{$slide->alternate}}" width="1920" height="580" decoding="async"
                             @if($loop->first) loading="eager" fetchpriority="high" @else loading="lazy" @endif>
                    </a>
                </div>
            @endforeach
        </div>
        @if(count($heroSlides) > 1)
            <div class="hl-hero__dots"></div>
        @endif
    </div>
</section>
@endif
