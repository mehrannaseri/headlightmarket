
<div class="col-xs-12 padding_x_0 total_info">
    <span>جمع کل : <span>{{number_format(optional($cart)->amount)}} تومان</span></span>
    <span class="pull-left">تعداد : <span>{{optional($cart)->items->count()}}</span></span>
</div>
    @include('part.productsInCart')
