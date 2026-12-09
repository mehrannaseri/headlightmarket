{{-- Line icon for a category without an uploaded image, picked from words in its title. $title --}}
@php
    $iconTitle = mb_strtolower($title ?? '');
    $icon = 'car';
    foreach ([
        'xenon' => ['زنون', 'xenon', 'hid'],
        'led' => ['led', 'ال‌ای‌دی', 'ال ای دی'],
        'fog' => ['مه'],
        'drl' => ['دیلایت', 'روز', 'drl'],
        'housing' => ['کاسه'],
        'lens' => ['طلق', 'شیشه'],
        'tail' => ['عقب', 'خطر', 'استپ', 'ترمز'],
        'bulb' => ['لامپ'],
        'head' => ['جلو', 'هدلایت', 'چراغ', 'headlight'],
    ] as $key => $words) {
        foreach ($words as $word) {
            if (mb_strpos($iconTitle, $word) !== false) { $icon = $key; break 2; }
        }
    }
@endphp
<svg class="hl-icon" viewBox="0 0 48 48" width="48" height="48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($icon)
        @case('head')
            <path d="M28 12c8 0 14 5.2 14 12s-6 12-14 12c-2 0-3-1-3-3V15c0-2 1-3 3-3z"/>
            <path d="M6 16h13M4 22h15M4 28h15M6 34h13"/>
            @break
        @case('tail')
            <path d="M7 13h24c6 0 10 4.5 10 10v2c0 5.5-4 10-10 10H7z"/>
            <path d="M7 24h34M20 13v22"/>
            <circle cx="30" cy="29.5" r="2"/>
            @break
        @case('housing')
            <path d="M8 12h32"/>
            <path d="M10 12c0 14.5 6.3 24 14 24s14-9.5 14-24"/>
            <circle cx="24" cy="22" r="4"/>
            <path d="M24 30v6"/>
            @break
        @case('lens')
            <rect x="7" y="10" width="34" height="28" rx="7"/>
            <path d="M14 19l6-4.5M14 27l13-10M30 33l5-3.5"/>
            @break
        @case('fog')
            <circle cx="31" cy="24" r="10"/>
            <circle cx="31" cy="24" r="4"/>
            <path d="M4 17c3-2.4 6 2.4 9 0M4 24c3-2.4 6 2.4 9 0M4 31c3-2.4 6 2.4 9 0"/>
            @break
        @case('xenon')
            <rect x="15" y="6" width="18" height="26" rx="9"/>
            <path d="M26 11l-5 8.5h6l-5 8.5"/>
            <path d="M19 32v9h10v-9"/>
            @break
        @case('led')
            <path d="M18 7h12v12l3 4v9H15v-9l3-4z"/>
            <path d="M21.5 12.5h5M21.5 17h5"/>
            <path d="M20 32v8h8v-8"/>
            <path d="M9 13l3 2M39 13l-3 2M7 22h3.5M41 22h-3.5"/>
            @break
        @case('drl')
            <path d="M5 31c8-10.5 22-15 38-12.5" stroke-width="3.4"/>
            <path d="M8 38c7.5-8 19-11.5 32-10.5" opacity=".45"/>
            <path d="M33 11l2-4M39 13l3-3.5M27 10l.5-4.5"/>
            @break
        @case('bulb')
            <path d="M24 6a12 12 0 0 0-7 21.7V32h14v-4.3A12 12 0 0 0 24 6z"/>
            <path d="M19 37h10M21 41.5h6"/>
            @break
        @default
            <path d="M7 29l4-11c1.2-3.3 3.4-4.5 6.5-4.5h13c3.1 0 5.3 1.2 6.5 4.5l4 11v8H7z"/>
            <path d="M7 29h34"/>
            <circle cx="14.5" cy="33" r="2"/><circle cx="33.5" cy="33" r="2"/>
            <path d="M11 37v4M37 37v4"/>
    @endswitch
</svg>
