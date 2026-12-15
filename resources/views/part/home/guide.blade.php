{{-- Quick shop band (replaces the halogen/xenon/LED guide at the employer's request):
     the four most-bought part types with real starting prices, linking to their categories. --}}
@php
    $quickShop = [
        ['title' => 'هدلایت', 'icon' => 'fa-lightbulb', 'desc' => 'هدلایت‌های MZM و لنزو با پایه‌های H1 تا 9005، سفید، آفتابی و لیمویی', 'from' => '۲٬۲۰۰٬۰۰۰'],
        ['title' => 'لنز چراغ', 'icon' => 'fa-dot-circle', 'desc' => 'لنز پروژکتور تک‌چشم تا پنج‌چشم برای نور متمرکز و خط کات تمیز', 'from' => '۵٬۹۰۰٬۰۰۰'],
        ['title' => 'چراغ مه‌شکن', 'icon' => 'fa-cloud', 'desc' => 'مه‌شکن بای LED داخل کروم و مشکی برای دید بهتر در مه و باران', 'from' => '۴٬۳۰۰٬۰۰۰'],
        ['title' => 'لامپ LED', 'icon' => 'fa-bolt', 'desc' => 'لامپ سکن، فندقی و استپ ترمز در رنگ‌های مختلف برای همه خودروها', 'from' => '۲۲۰٬۰۰۰'],
    ];
    // each card links to the category with its title (any category, not only the ones picked for the home page;
    // a ZWNJ or a space in the title both match). A card whose category is missing or has no products is left out.
    $plain = function($title){ return trim(str_replace("\u{200C}", ' ', $title)); };
    $quickCategories = \App\Models\Category::with('metaTag')->hasProducts()->get()->keyBy(function($category) use ($plain){ return $plain($category->title); });
    $quickShop = collect($quickShop)->map(function($item) use ($quickCategories, $plain){
        return $item + ['link' => \App\Libraries\Helper::link($quickCategories->get($plain($item['title'])))];
    })->filter(function($item){ return $item['link']; });
@endphp
@if($quickShop->isNotEmpty())
<section class="hl-band hl-quick" data-reveal aria-labelledby="hlQuickTitle">
    <div class="hl-band__head">
        <div>
            <span class="hl-kicker">خرید سریع</span>
            <h2 class="hl-band__title" id="hlQuickTitle">پرفروش‌ترین قطعه‌های فروشگاه</h2>
        </div>
    </div>
    <div class="hl-quick__grid">
        @foreach($quickShop as $item)
            <a class="hl-quick__card" href="{{ $item['link'] }}">
                <span class="hl-quick__icon"><i class="fas {{ $item['icon'] }}"></i></span>
                <strong>{{ $item['title'] }}</strong>
                <p>{{ $item['desc'] }}</p>
                <span class="hl-quick__price">شروع قیمت از <b>{{ $item['from'] }} تومان</b></span>
                <span class="hl-quick__go">مشاهده محصولات <i class="fas fa-arrow-left"></i></span>
            </a>
        @endforeach
    </div>
</section>
@endif
