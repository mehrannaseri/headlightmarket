{{-- Brand logo: the shop's logo (emblem + name) laid out side by side so its words stay readable at header size, on a
     transparent background; the white of its lettering is dark here, or it would vanish on the light pages
     (js/images/logo-headlight-wide.webp, made from logo-headlight-original.jpg). $size: '' | 'sm' | 'lg' --}}
<span class="hl-logo {{ isset($size) && $size ? 'hl-logo--'.$size : '' }}">
    <img class="hl-logo__img" src="{{asset('js/images/logo-headlight-wide.webp')}}" alt="{{config('setting.brand.name')}}" width="882" height="192" decoding="async">
</span>
