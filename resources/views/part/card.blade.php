@foreach($products as $product)
    <div class="{{$size}}">
        @include('part.product-card', ['product' => $product, 'heading' => $heading ?? null, 'lazy' => $loop->index >= 4])
    </div>
@endforeach
