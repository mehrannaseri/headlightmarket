{{-- Same output rules as Helper::getPrice(), but with well-formed markup
     (the helper leaves a <b> unclosed on discounted products, which breaks the card layout). --}}
@php
    list($mpPrice, $mpOffer, $mpDiscount) = $product->getPrice();
@endphp
<span class="price {{$mpDiscount > 0 ? 'is-sale' : ''}}">
    @if(! $mpPrice)
        <b>تماس بگیرید</b>
    @elseif($mpDiscount > 0)
        <span class="offered">{{number_format($mpPrice)}} تومان</span>
        <b>{{number_format($mpOffer)}} تومان</b>
    @else
        <b>{{is_numeric($mpPrice) ? number_format($mpPrice).' تومان' : $mpPrice}}</b>
    @endif
</span>
