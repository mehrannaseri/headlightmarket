<ul class="items col-xs-12 padding_x_0" id="cartItems">
@foreach($cart->items as $item)
    <li>
        <img class="cart-image" src="{{\App\Libraries\Helper::image(@$item->product->file->data->url)}}" alt="{{$item->product->name}}" />
        <span>
              <span class="item-name">{{$item->product->name}} {{$item->variant ? ' - '.$item->variant->title : ''}}</span><br>
              <span class="item-price">{{number_format($item->unit_price)}} تومان</span>
              <span class="item-quantity">تعداد : {{$item->quantity}}</span>
            </span>
{{--        <span class="remove"><i class="fas fa-times"></i></span>--}}
    </li>
@endforeach
</ul>
