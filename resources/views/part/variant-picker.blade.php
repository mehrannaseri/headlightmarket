{{-- Variant picker: one row per attribute the product varies by (color swatches, dropdown or buttons).
     js/variants.js keeps #variantId, the price and the stock text in sync with the selection. --}}
@php
    $pickerSelected = \App\Libraries\Helper::defaultVariant($product);
    $pickerSelectedValues = $pickerSelected ? $pickerSelected->values->pluck('id')->all() : [];
    $pickerValues = $product->variants->flatMap(function($variant){ return $variant->values; })->unique('id')->sortBy('id');
    $pickerData = $product->variants->map(function($variant) use ($product){
        return [
            'id' => $variant->id,
            'values' => $variant->values->pluck('id')->values(),
            'quantity' => (int) $variant->quantity,
            'price' => \App\Libraries\Helper::variantPriceHtml($product, $variant),
        ];
    })->values();
@endphp
<div class="mp-variants" data-variants>
    @foreach($product->variant_attributes as $attribute)
        @php
            $axisValues = $pickerValues->where('attribute_id', $attribute->id);
            $axisSelected = $axisValues->first(function($value) use ($pickerSelectedValues){ return in_array($value->id, $pickerSelectedValues); });
        @endphp
        <div class="mp-variants__axis mp-variants__axis--{{$attribute->display}}" data-axis="{{$attribute->id}}">
            <div class="mp-variants__label">
                <span>{{$attribute->name}}</span>
                <strong data-axis-selected>{{optional($axisSelected)->value}}</strong>
            </div>
            @if($attribute->display == 'select')
                <div class="mp-variants__select">
                    <select data-axis-input aria-label="{{$attribute->name}}">
                        @foreach($axisValues as $value)
                            <option value="{{$value->id}}" data-label="{{$value->value}}" {{optional($axisSelected)->id == $value->id ? 'selected' : ''}}>{{$value->value}}</option>
                        @endforeach
                    </select>
                    <i class="fas fa-chevron-down" aria-hidden="true"></i>
                </div>
            @else
                <div class="mp-variants__options" role="radiogroup" aria-label="{{$attribute->name}}">
                    @foreach($axisValues as $value)
                        @if($attribute->display == 'color')
                            <button type="button" class="mp-variant-opt mp-variant-opt--color" data-value="{{$value->id}}" data-label="{{$value->value}}"
                                    role="radio" aria-checked="{{optional($axisSelected)->id == $value->id ? 'true' : 'false'}}" title="{{$value->value}}"
                                    style="--swatch: {{$value->color ?: '#9aa4b2'}}">
                                <span class="mp-variant-opt__swatch"></span>
                                <span class="sr-only">{{$value->value}}</span>
                            </button>
                        @else
                            <button type="button" class="mp-variant-opt" data-value="{{$value->id}}" data-label="{{$value->value}}"
                                    role="radio" aria-checked="{{optional($axisSelected)->id == $value->id ? 'true' : 'false'}}">{{$value->value}}</button>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    @endforeach
    <input type="hidden" id="variantId" value="{{optional($pickerSelected)->id}}">
    <script type="application/json" data-variants-json>@json($pickerData)</script>
</div>
