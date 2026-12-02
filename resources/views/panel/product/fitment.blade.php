{{-- Part type and the car models the product fits (vehicle finder on the home page) --}}
@php
    $fitmentPartType = old('part_type', optional($product ?? null)->part_type_id);
    $fitmentModels = array_map('intval', old('car_models', isset($product) ? $product->carModels->pluck('id')->all() : []));
@endphp
<div class="form-group">
    <label for="part_type">نوع قطعه</label>
    <select name="part_type" id="part_type" class="form-control">
        <option value="">انتخاب نشده</option>
        @foreach($partTypes as $partType)
            <option value="{{$partType->id}}" {{(string) $fitmentPartType === (string) $partType->id ? 'selected' : ''}}>{{$partType->name}}{{$partType->status ? '' : ' (غیرفعال)'}}</option>
        @endforeach
    </select>
</div>
<div class="form-group">
    <label>خودروهای سازگار</label>
    <select dir="rtl" name="car_models[]" multiple class="form-control select2" data-placeholder="مدل خودرو را جستجو کنید، مثلا پژو 206">
        @foreach($carBrands as $brand)
            <optgroup label="{{$brand->name}}">
                @foreach($brand->models as $model)
                    <option value="{{$model->id}}" {{in_array($model->id, $fitmentModels) ? 'selected' : ''}}>{{$model->name}}{{$model->status ? '' : ' (غیرفعال)'}}</option>
                @endforeach
            </optgroup>
        @endforeach
    </select>
    <p class="help-block">محصول در جستجوی خودروی صفحه اصلی برای این مدل ها نمایش داده می شود. برند و مدل ها از منوی «خودرو و نوع قطعه» مدیریت می شوند.</p>
</div>
