{{-- One product card. $product; optional $heading ('h4') and $lazy (default true) --}}
@php($cardLink = \App\Libraries\Helper::link($product))
<article class="mp-card {{$product->quantity == 0 ? 'is-out' : ''}}">
    <a class="mp-card__media" href="{{$cardLink}}">
        <img src="{{\App\Libraries\Helper::image(@$product->file->data->url)}}" alt="{{$product->name}}" width="400" height="400" {{($lazy ?? true) ? 'loading=lazy' : 'decoding=async'}}>
        @if($product->quantity == 0)
            <span class="mp-badge mp-badge--muted status">ناموجود</span>
        @elseif($product->discount)
            <span class="mp-badge mp-badge--off card_off">{{'%'.$product->discount->value.' تخفیف'}}</span>
        @elseif($product->special_offer)
            <span class="mp-badge mp-badge--offer"><i class="fas fa-bolt"></i> ویژه</span>
        @endif
        @if($product->quantity > 0 && $product->discount && $product->discount->expire_at && \Carbon\Carbon::parse($product->discount->expire_at)->isFuture())
            <div class="discount-countdown mp-countdown" data-expire="{{ \Carbon\Carbon::parse($product->discount->expire_at)->timestamp }}">
                <i class="far fa-clock"></i>
                <span class="countdown-timer">
                    <span class="countdown-block"><span class="cd-num cd-days">--</span><span class="cd-unit">روز</span></span>
                    <span class="countdown-block"><span class="cd-num cd-hours">--</span><span class="cd-unit">ساعت</span></span>
                    <span class="countdown-block"><span class="cd-num cd-mins">--</span><span class="cd-unit">دقیقه</span></span>
                    <span class="countdown-block"><span class="cd-num cd-secs">--</span><span class="cd-unit">ثانیه</span></span>
                </span>
            </div>
        @endif
    </a>
    <div class="mp-card__body">
        <a href="{{$cardLink}}">
            @if(($heading ?? null) == 'h4')
                <h4 class="mp-card__title">{{$product->name}}</h4>
            @else
                <h3 class="mp-card__title">{{$product->name}}</h3>
            @endif
        </a>
        <div class="mp-card__foot">
            <div class="mp-card__price">
                @if($product->quantity == 0)
                    <span class="mp-card__na">ناموجود</span>
                @else
                    @include('part.price', ['product' => $product])
                @endif
            </div>
            <a href="{{$cardLink}}" class="mp-card__cta" title="خرید محصول" aria-label="خرید محصول">
                <i class="fas fa-shopping-bag"></i>
            </a>
        </div>
    </div>
</article>
