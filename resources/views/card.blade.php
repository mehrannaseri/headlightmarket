@foreach($products as $product)
    <div class="{{$size}}">
        <div class="col-xs-12 product_card">
            <span class="status">{{$product->quantity == 0 ? 'ناموجود' : ''}}</span>
            <span class="card_off">{{$product->discount ? '%'.$product->discount->value.' تخفیف' : ''}}</span>
            @if($product->discount && $product->discount->expire_at && \Carbon\Carbon::parse($product->discount->expire_at)->isFuture())
                <div class="discount-countdown" data-expire="{{ \Carbon\Carbon::parse($product->discount->expire_at)->timestamp }}">
                    <span class="countdown-timer">
                        <span class="countdown-block"><span class="cd-num cd-days">--</span><span class="cd-unit">روز</span></span>
                        <span class="countdown-block"><span class="cd-num cd-hours">--</span><span class="cd-unit">ساعت</span></span>
                        <span class="countdown-block"><span class="cd-num cd-mins">--</span><span class="cd-unit">دقیقه</span></span>
                        <span class="countdown-block"><span class="cd-num cd-secs">--</span><span class="cd-unit">ثانیه</span></span>
                    </span>
                    <span class="countdown-label">پایان تخفیف:</span>
                </div>
            @endif
            <a href="{{\App\Libraries\Helper::link($product)}}">
            <img class="img-responsive" src="{{\App\Libraries\Helper::image(@$product->file->data->url)}}" alt="{{$product->name}}">
            </a>
            <div class="col-xs-12 description">
                <a href="{{\App\Libraries\Helper::link($product)}}">
                    @if(isset($heading))
                        @switch($heading)
                            @case('h4')
                            <h4 class="title">{{$product->name}}</h4>
                            @break
                        @endswitch
                    @else
                    <h3 class="title">{{$product->name}}</h3>
                    @endif
                </a>
                {!! \App\Libraries\Helper::getPrice($product) !!}
                <div class="col-xs-12 padding_x_0 margin_top_10">
                    <a href="{{\App\Libraries\Helper::link($product)}}" class="btn custom_btn custom_a"><i class="fas fa-shopping-bag"></i>خرید محصول</a>
                    <!--<button type="button" class="btn custom_btn"><i class="far fa-heart padding_x_0"></i></button>-->
                </div>
            </div>
        </div>
    </div>
@endforeach

