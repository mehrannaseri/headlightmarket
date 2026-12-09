{{-- Brand lockup: high-beam lamp mark + wordmark. $size: '' | 'sm' | 'lg' --}}
<span class="hl-logo {{ isset($size) && $size ? 'hl-logo--'.$size : '' }}">
    <svg class="hl-logo__mark" viewBox="0 0 48 48" width="44" height="44" aria-hidden="true" focusable="false">
        <defs>
            <linearGradient id="hlBeam{{ $uid ?? '' }}" gradientUnits="userSpaceOnUse" x1="6" y1="8" x2="42" y2="40">
                <stop offset="0" stop-color="#ffe680"/>
                <stop offset=".55" stop-color="#ffc400"/>
                <stop offset="1" stop-color="#ffa800"/>
            </linearGradient>
        </defs>
        <rect x="1" y="1" width="46" height="46" rx="14" fill="#14161b"/>
        <rect x="1.5" y="1.5" width="45" height="45" rx="13.5" fill="none" stroke="#ffffff" stroke-opacity=".12"/>
        <path d="M27 13.5c7.4 0 12 4.6 12 10.5s-4.6 10.5-12 10.5c-1.7 0-2.6-.9-2.6-2.6V16.1c0-1.7.9-2.6 2.6-2.6z" fill="url(#hlBeam{{ $uid ?? '' }})"/>
        <g stroke="url(#hlBeam{{ $uid ?? '' }})" stroke-width="2.6" stroke-linecap="round">
            <path d="M9 16.5h11"/>
            <path d="M7 22h13"/>
            <path d="M7 27.5h13"/>
            <path d="M9 33h11"/>
        </g>
    </svg>
    <span class="hl-logo__text">
        <span class="hl-logo__name">{{ config('setting.brand.name') }}</span>
        <span class="hl-logo__en">{{ config('setting.brand.name_en') }}</span>
    </span>
</span>
