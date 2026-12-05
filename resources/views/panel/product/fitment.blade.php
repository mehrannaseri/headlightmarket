{{-- The car models the product fits (vehicle finder on the home page) --}}
@php
    $fitmentModels = array_map('intval', old('car_models', isset($product) ? $product->carModels->pluck('id')->all() : []));
@endphp
<div class="form-group">
    <label>خودروهای سازگار <small class="text-muted" id="fitment_count"></small></label>
    <select dir="rtl" name="car_models[]" id="fitment_models" multiple class="form-control select2" data-placeholder="مدل خودرو را جستجو کنید، مثلا پژو 206">
        @foreach($carBrands as $brand)
            <optgroup label="{{$brand->name}}">
                @foreach($brand->models as $model)
                    <option value="{{$model->id}}" {{in_array($model->id, $fitmentModels) ? 'selected' : ''}}>{{$model->name}}{{$model->status ? '' : ' (غیرفعال)'}}</option>
                @endforeach
            </optgroup>
        @endforeach
    </select>
    <div class="form-inline" style="margin-top: 8px">
        <select id="fitment_brand" class="form-control input-sm">
            <option value="">انتخاب برند…</option>
            @foreach($carBrands as $brand)
                <option value="{{$brand->id}}">{{$brand->name}}</option>
            @endforeach
        </select>
        <button type="button" class="btn btn-default btn-sm" onclick="fitmentBrand(true)"><i class="fa fa-plus"></i> همه مدل های این برند</button>
        <button type="button" class="btn btn-link btn-sm" onclick="fitmentBrand(false)">حذف مدل های این برند</button>
        <button type="button" class="btn btn-link btn-sm text-red" onclick="$('#fitment_models').val([]).trigger('change')">پاک کردن همه</button>
    </div>
    <p class="help-block">محصول در جستجوی خودروی صفحه اصلی برای این مدل ها نمایش داده می شود. برند و مدل ها از منوی «برند و مدل خودرو» مدیریت می شوند.</p>
</div>
<script>
    var fitmentBrandModels = {!! json_encode($carBrands->mapWithKeys(function($brand){ return [$brand->id => $brand->models->pluck('id')]; })) !!};
    function fitmentBrand(add){
        var brand = document.getElementById('fitment_brand').value;
        if(! brand) return;
        var ids = (fitmentBrandModels[brand] || []).map(String);
        var current = $('#fitment_models').val() || [];
        var next = add ? current.concat(ids.filter(function(id){ return current.indexOf(id) < 0; }))
                       : current.filter(function(id){ return ids.indexOf(id) < 0; });
        $('#fitment_models').val(next).trigger('change');
    }
    document.addEventListener('DOMContentLoaded', function(){
        $('#fitment_models').on('change', function(){
            var count = ($(this).val() || []).length;
            document.getElementById('fitment_count').textContent = count ? '(' + count + ' مدل انتخاب شده)' : '';
        }).trigger('change');
    });
</script>
