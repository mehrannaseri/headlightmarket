<div class="form-group">
    <label for="exampleInputEmail1">پیوند یکتا (فقط قسمت آخر url را شامل می شود)</label>
    <input type="text" name="flag" value="{{isset($data) ? str_replace('-', ' ', optional($data->metaTag)->flag) : old('flag')}}" class="form-control" id="exampleInputEmail1" placeholder="">
    @isset($flag_hint)<p class="help-block">{{$flag_hint}}</p>@endisset
</div>
<div class="form-group">
    <label for="exampleInputEmail1">متا عنوان</label>
    <input type="text" name="meta_title" value="{{isset($data) ? optional($data->metaTag)->title : old('meta_title')}}" class="form-control" id="exampleInputEmail1" placeholder="">
</div>
<div class="form-group">
    <label for="exampleInputEmail1">متا توضیح</label>
    <input type="text" name="description" value="{{isset($data) ? optional($data->metaTag)->description : old('description')}}" class="form-control" id="exampleInputEmail1" placeholder="">
</div>
<div class="form-group">
    <label for="exampleInputEmail1">لینک canonical</label>
    <input type="text" name="canonical" value="{{isset($data) ? optional($data->metaTag)->canonical : old('canonical')}}" class="form-control" id="exampleInputEmail1" placeholder="">
</div>
