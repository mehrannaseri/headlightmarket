<div class="mp-od">
    @foreach($order->cart->items as $item)
        <div class="mp-od__item">
            <span class="mp-pay-items__img">
                <img src="{{\App\Libraries\Helper::image(@$item->product->file->data->url)}}" alt="{{optional($item->product)->name}}">
                @if($item->quantity > 1)<span class="mp-pay-items__qty">{{$item->quantity}}</span>@endif
            </span>
            <span class="mp-od__info">
                <span class="mp-od__name">{{optional($item->product)->name}} {{$item->variant ? ' - '.$item->variant->title : ''}}</span>
                <small>{{$item->quantity}} عدد</small>
            </span>
            <span class="mp-od__price price">{{number_format($item->amount)}} تومان</span>
        </div>
    @endforeach
    <div class="mp-od__totals">
        <div><span>جمع کالاها</span><span>{{number_format($order->amount)}} تومان</span></div>
        @if($order->discount > 0)
            <div class="is-discount"><span>تخفیف</span><span>{{number_format($order->discount)}} تومان</span></div>
        @endif
        <div><span>هزینه ارسال</span><span>{{$order->shipping > 0 ? number_format($order->shipping).' تومان' : 'رایگان'}}</span></div>
        <div class="is-total"><span>مبلغ پرداخت شده</span><span>{{number_format($order->payable)}} تومان</span></div>
    </div>
</div>
