<aside class="mp-filter" id="product_side" aria-label="فیلترها">
    <div class="mp-filter__head">
        <span class="mp-filter__heading"><i class="fas fa-sliders-h"></i>فیلترها</span>
        <button type="button" class="mp-filter__close" onclick="show_side('product_side')" aria-label="بستن">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <div class="mp-filter__body">
        @if($category->child->count() > 0)
            <details class="mp-filter__group" open>
                <summary class="mp-filter__title">زیر شاخه ها</summary>
                <ul class="mp-subcats">
                    @foreach($category->child as $child)
                        <li><a href="{{asset('products/'.$child->id.'/'.str_replace(' ','-', $child->title))}}" class="{{$child->id == $category->id ? 'active' : ''}}">{{$child->title}}</a></li>
                        @if($child->child->count() > 0)
                            <ul class="mp-subcats mp-subcats--nested">
                                @foreach($child->child as $ch)
                                    <li><a href="{{asset('products/'.$ch->id.'/'.str_replace(' ','-', $ch->title))}}" class="{{$ch->id == $category->id ? 'active' : ''}}">{{$ch->title}}</a></li>
                                @endforeach
                            </ul>
                        @endif
                    @endforeach
                </ul>
            </details>
        @endif
        @foreach($filters[0] as $filter)
            <details class="mp-filter__group" open>
                <summary class="mp-filter__title">{{$filter->name}}</summary>
                <div class="mp-filter__options">
                    @foreach($filter->items as $item)
                        <label class="mp-check">
                            <input type="checkbox" onchange="filter(this,'{{$category->id}}', '{{URL::asset('')}}', '{{$filter->name}}','{{$item->id}}')" name="category" id="category_{{$item->id}}"/>
                            <span class="mp-check__box"><i class="fas fa-check"></i></span>
                            <span class="mp-check__label">{{$item->value}}</span>
                        </label>
                    @endforeach
                </div>
            </details>
        @endforeach
    </div>
    <div class="mp-filter__foot">
        <button type="button" class="mp-filter__apply" onclick="show_side('product_side')">مشاهده نتایج</button>
    </div>
</aside>
<div class="mp-filter-backdrop" onclick="show_side('product_side')"></div>
