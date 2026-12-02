{{-- Buyer's guide: halogen vs. xenon vs. LED (indicative values) --}}
@php
    $hlTech = [
        [
            'key' => 'halogen', 'name' => 'هالوژن', 'en' => 'HALOGEN', 'kelvin' => '۳۲۰۰K', 'kelvin_pos' => 12,
            'text' => 'نور زرد و گرم، قیمت مناسب و نصب ساده؛ گزینه‌ی استاندارد بیشتر خودروها.',
            'bars' => ['شدت نور' => 2, 'طول عمر' => 1, 'مصرف بهینه' => 1],
        ],
        [
            'key' => 'xenon', 'name' => 'زنون', 'en' => 'XENON / HID', 'kelvin' => '۴۳۰۰ تا ۶۰۰۰K', 'kelvin_pos' => 58,
            'text' => 'نور بسیار قوی با پرتاب بلند؛ مناسب جاده‌های بین‌شهری و رانندگی در شب.',
            'bars' => ['شدت نور' => 5, 'طول عمر' => 3, 'مصرف بهینه' => 3],
        ],
        [
            'key' => 'led', 'name' => 'ال‌ای‌دی', 'en' => 'LED', 'kelvin' => '۵۵۰۰ تا ۶۵۰۰K', 'kelvin_pos' => 82,
            'text' => 'نور سفید و یکنواخت، روشن شدن آنی، مصرف کم و طول عمر بسیار بالا.',
            'bars' => ['شدت نور' => 4, 'طول عمر' => 5, 'مصرف بهینه' => 5],
        ],
    ];
@endphp
<section class="mp-section hl-guide" data-reveal>
    <header class="mp-section__head">
        <h2 class="mp-section__title">کدام نور برای خودروی شما بهتر است؟</h2>
        <span class="hl-guide__note">مقادیر تقریبی است</span>
    </header>
    <div class="hl-guide__grid">
        @foreach($hlTech as $tech)
            <article class="hl-tech hl-tech--{{$tech['key']}}">
                <div class="hl-tech__top">
                    <span class="hl-tech__bulb" aria-hidden="true"><i class="fas fa-lightbulb"></i></span>
                    <div>
                        <h3 class="hl-tech__name">{{$tech['name']}}</h3>
                        <span class="hl-tech__en">{{$tech['en']}}</span>
                    </div>
                </div>
                <p class="hl-tech__text">{{$tech['text']}}</p>
                <div class="hl-kelvin" aria-label="دمای رنگ {{$tech['kelvin']}}">
                    <div class="hl-kelvin__bar"><i style="right: {{$tech['kelvin_pos']}}%"></i></div>
                    <div class="hl-kelvin__legend"><span>گرم</span><strong>{{$tech['kelvin']}}</strong><span>سرد</span></div>
                </div>
                <ul class="hl-tech__bars">
                    @foreach($tech['bars'] as $label => $value)
                        <li>
                            <span>{{$label}}</span>
                            <span class="hl-meter" aria-label="{{$value}} از ۵">
                                @for($i = 1; $i <= 5; $i++)<i class="{{$i <= $value ? 'is-on' : ''}}"></i>@endfor
                            </span>
                        </li>
                    @endforeach
                </ul>
                <a class="hl-tech__link" href="{{route('search', ['q' => $tech['key'] == 'halogen' ? 'لامپ هالوژن' : ($tech['key'] == 'xenon' ? 'زنون' : 'لامپ LED')])}}">
                    مشاهده محصولات <i class="fas fa-arrow-left"></i>
                </a>
            </article>
        @endforeach
    </div>
</section>
