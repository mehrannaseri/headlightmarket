{{-- Vehicle finder: brand -> model -> part, submitted as a regular search query --}}
@php
    $hlVehicles = [
        'ایران‌خودرو' => ['پژو 206', 'پژو 207', 'پژو 405', 'پژو پارس', 'سمند', 'دنا', 'رانا', 'تارا', 'هایما'],
        'سایپا' => ['پراید', 'تیبا', 'ساینا', 'کوییک', 'شاهین', 'اطلس'],
        'کیا' => ['سراتو', 'اسپورتیج', 'اپتیما', 'ریو'],
        'هیوندای' => ['النترا', 'سوناتا', 'توسان', 'آزرا', 'اکسنت'],
        'تویوتا' => ['کمری', 'کرولا', 'پرادو', 'یاریس'],
        'رنو' => ['ال90', 'ساندرو', 'مگان', 'کپچر'],
        'ام‌وی‌ام' => ['X22', 'X33', 'MVM 315', 'MVM 110'],
        'چری' => ['تیگو 7', 'تیگو 5', 'آریزو 5'],
        'جک' => ['S5', 'J4', 'S3'],
    ];
    $hlParts = ['چراغ جلو', 'چراغ عقب', 'کاسه چراغ', 'طلق چراغ', 'چراغ مه‌شکن', 'لامپ LED', 'لامپ زنون', 'دیلایت'];
    $hlPopular = ['پژو 206', 'پژو 405', 'پراید', 'سمند', 'دنا', 'تیبا', 'پژو پارس', 'ساینا', 'رانا', 'کوییک', 'تارا', 'شاهین'];
@endphp
<section class="hl-finder" id="hlFinder" data-reveal>
    <div class="hl-finder__head">
        <span class="hl-finder__icon"><i class="fas fa-car-side"></i></span>
        <div>
            <h2 class="hl-finder__title">چراغ مخصوص خودروی خودت رو پیدا کن</h2>
            <p class="hl-finder__sub">برند، مدل و نوع قطعه رو انتخاب کن تا محصولات سازگار رو ببینی.</p>
        </div>
    </div>

    <form class="hl-finder__form" action="{{route('search')}}" method="get" data-hl-finder>
        <label class="hl-select">
            <span>برند خودرو</span>
            <select data-hl-brand aria-label="برند خودرو">
                <option value="">انتخاب برند</option>
                @foreach($hlVehicles as $brand => $models)
                    <option value="{{$brand}}">{{$brand}}</option>
                @endforeach
            </select>
        </label>
        <label class="hl-select">
            <span>مدل</span>
            <select data-hl-model aria-label="مدل خودرو" disabled>
                <option value="">ابتدا برند را انتخاب کنید</option>
            </select>
        </label>
        <label class="hl-select">
            <span>نوع قطعه</span>
            <select data-hl-part aria-label="نوع قطعه">
                <option value="">همه قطعات</option>
                @foreach($hlParts as $part)
                    <option value="{{$part}}">{{$part}}</option>
                @endforeach
            </select>
        </label>
        <input type="hidden" name="q" value="">
        <button type="submit" class="mp-btn hl-finder__submit"><i class="fas fa-search"></i>جستجو</button>
    </form>

    <div class="hl-finder__popular">
        <span class="hl-finder__label">خودروهای پرطرفدار</span>
        <div class="hl-chips">
            @foreach($hlPopular as $model)
                <a class="hl-chip" href="{{route('search', ['q' => $model])}}">{{$model}}</a>
            @endforeach
        </div>
    </div>
    <script type="application/json" data-hl-vehicles>{!! json_encode($hlVehicles, JSON_UNESCAPED_UNICODE) !!}</script>
</section>
