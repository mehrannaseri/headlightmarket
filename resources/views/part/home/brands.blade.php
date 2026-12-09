{{-- Car brands the store has parts for (car_brands / car_models), each opening the vehicle finder --}}
@if($finderBrands->isNotEmpty())
<section class="mp-section hl-brands" data-reveal>
    <header class="mp-section__head">
        <div>
            <span class="hl-kicker">سازگار با خودروی شما</span>
            <h2 class="mp-section__title">خرید بر اساس برند خودرو</h2>
        </div>
    </header>
    <div class="hl-brands__grid">
        @foreach($finderBrands as $brand)
            <a class="hl-brand" href="{{route('finder', ['brand' => $brand->id])}}">
                <span class="hl-brand__en">{{$brand->name_en ?: $brand->name}}</span>
                <span class="hl-brand__fa">{{$brand->name}}</span>
                <small>{{number_format($brand->models->count())}} مدل</small>
            </a>
        @endforeach
    </div>
</section>
@endif
