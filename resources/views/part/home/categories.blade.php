{{-- Category tiles: the uploaded category image, or a matching line icon --}}
@if(sizeof($categories))
<section class="mp-section hl-cats" id="hlCats" data-reveal>
    <header class="mp-section__head">
        <div>
            <span class="hl-kicker">دسته‌بندی‌ها</span>
            <h2 class="mp-section__title">خرید بر اساس نوع قطعه</h2>
        </div>
    </header>
    <div class="hl-cats__grid">
        @foreach($categories as $category)
            <a class="hl-cat" href="{{\App\Libraries\Helper::link($category)}}">
                <span class="hl-cat__icon {{@$category->file->data->url ? 'has-image' : ''}}">
                    @if(@$category->file->data->url)
                        <img src="{{\App\Libraries\Helper::image($category->file->data->url)}}" alt="" loading="lazy">
                    @else
                        @include('part.category-icon', ['title' => $category->title])
                    @endif
                </span>
                <span class="hl-cat__title">{{$category->title}}</span>
                <span class="hl-cat__go" aria-hidden="true"><i class="fas fa-arrow-left"></i></span>
            </a>
        @endforeach
    </div>
</section>
@endif
