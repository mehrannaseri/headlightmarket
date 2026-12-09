{{-- One category of the shop filter, with its subcategories. $category, $chosen (ids), $depth --}}
<label class="mp-check {{$depth ? 'mp-shop__sub' : ''}}" style="--depth: {{$depth}}">
    <input type="checkbox" name="category[]" value="{{$category->id}}" {{in_array($category->id, $chosen) ? 'checked' : ''}}>
    <span class="mp-check__box"><i class="fas fa-check"></i></span>
    <span class="mp-check__label">{{$category->title}}</span>
</label>
@if($depth < 2)
    @foreach($category->child as $child)
        @include('part.shop-category', ['category' => $child, 'chosen' => $chosen, 'depth' => $depth + 1])
    @endforeach
@endif
