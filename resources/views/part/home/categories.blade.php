{{-- Categories: a row of round tiles (story style, as on Moboplus), each a little lamp that lights up on hover;
     the uploaded category image, or a matching line icon. Slid by the script at the bottom of index.blade.php. --}}
@if(sizeof($categories))
<section class="mp-section hl-cats" id="hlCats" data-reveal aria-labelledby="hlCatsTitle">
    <h2 class="mp-sr-only" id="hlCatsTitle">خرید بر اساس نوع قطعه</h2>
    <div class="swiper hl-cats__swiper">
        <div class="swiper-wrapper">
            @foreach($categories as $category)
                <a class="swiper-slide hl-cat" href="{{\App\Libraries\Helper::link($category)}}">
                    <span class="hl-cat__ring">
                        <span class="hl-cat__lamp {{@$category->file->data->url ? 'has-image' : ''}}">
                            @if(@$category->file->data->url)
                                <img src="{{\App\Libraries\Helper::image($category->file->data->url)}}" alt="" loading="lazy">
                            @else
                                @include('part.category-icon', ['title' => $category->title])
                            @endif
                        </span>
                    </span>
                    <span class="hl-cat__title">{{$category->title}}</span>
                </a>
            @endforeach
        </div>
    </div>
    <button type="button" class="mp-nav-btn hl-cats__nav hl-cats__nav--prev" aria-label="قبلی"><i class="fas fa-chevron-right"></i></button>
    <button type="button" class="mp-nav-btn hl-cats__nav hl-cats__nav--next" aria-label="بعدی"><i class="fas fa-chevron-left"></i></button>
</section>
@endif
