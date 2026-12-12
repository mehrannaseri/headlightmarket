{{-- Buyer's guide on a carbon band: halogen vs. xenon vs. LED, each with a beam in its colour temperature (indicative values) --}}
@php
    $hlTech = [
        [
            'key' => 'halogen', 'name' => 'هالوژن', 'en' => 'HALOGEN', 'kelvin' => '۳۲۰۰K', 'kelvin_pos' => 14,
            'text' => 'نور زرد و گرم، قیمت مناسب و نصب ساده؛ گزینه‌ی استاندارد بیشتر خودروها.',
            'bars' => ['شدت نور' => 2, 'طول عمر' => 1, 'مصرف بهینه' => 1],
            'q' => 'لامپ هالوژن',
        ],
        [
            'key' => 'xenon', 'name' => 'زنون', 'en' => 'XENON / HID', 'kelvin' => '۴۳۰۰ تا ۶۰۰۰K', 'kelvin_pos' => 56,
            'text' => 'نور بسیار قوی با پرتاب بلند؛ مناسب جاده‌های بین‌شهری و رانندگی در شب.',
            'bars' => ['شدت نور' => 5, 'طول عمر' => 3, 'مصرف بهینه' => 3],
            'q' => 'زنون',
        ],
        [
            'key' => 'led', 'name' => 'ال‌ای‌دی', 'en' => 'LED', 'kelvin' => '۵۵۰۰ تا ۶۵۰۰K', 'kelvin_pos' => 80,
            'text' => 'نور سفید و یکنواخت، روشن شدن آنی، مصرف کم و طول عمر بسیار بالا.',
            'bars' => ['شدت نور' => 4, 'طول عمر' => 5, 'مصرف بهینه' => 5],
            'q' => 'لامپ LED',
        ],
    ];
    // the shop filtered by the "نوع لامپ" attribute once products carry that type; until then a search for `q`
    $hlLightTypes = \App\Models\Value::whereIn('code', array_column($hlTech, 'key'))
        ->where(function($query){
            $query->whereHas('products')->orWhereHas('variants.product', function($query){ $query->whereNull('products.deleted_at'); });
        })->pluck('id', 'code');
@endphp
<section class="hl-band hl-guide" data-reveal>
    <header class="hl-band__head">
        <div>
            <span class="hl-kicker">راهنمای خرید</span>
            <h2 class="hl-band__title">کدام نور برای خودروی شما بهتر است؟</h2>
        </div>
        <div class="hl-spectrum" aria-hidden="true">
            <div class="hl-spectrum__bar">
                @foreach($hlTech as $tech)
                    <i style="right: {{$tech['kelvin_pos']}}%"><span>{{$tech['name']}}</span></i>
                @endforeach
            </div>
            <div class="hl-spectrum__legend"><span>نور گرم</span><span>دمای رنگ (کلوین) — مقادیر تقریبی</span><span>نور سرد</span></div>
        </div>
    </header>
    <div class="hl-guide__grid">
        @foreach($hlTech as $tech)
            <article class="hl-tech hl-tech--{{$tech['key']}}">
                <div class="hl-tech__beam" aria-hidden="true"><i></i></div>
                <div class="hl-tech__top">
                    <h3 class="hl-tech__name">{{$tech['name']}}</h3>
                    <span class="hl-tech__en">{{$tech['en']}}</span>
                    <span class="hl-tech__kelvin">{{$tech['kelvin']}}</span>
                </div>
                <p class="hl-tech__text">{{$tech['text']}}</p>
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
                <a class="hl-tech__link" href="{{isset($hlLightTypes[$tech['key']]) ? route('shop', ['value' => [$hlLightTypes[$tech['key']]]]) : route('search', ['q' => $tech['q']])}}">
                    مشاهده محصولات <i class="fas fa-arrow-left"></i>
                </a>
            </article>
        @endforeach
    </div>
</section>
