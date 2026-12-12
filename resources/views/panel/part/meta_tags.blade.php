{{--
    SEO fields of a model page (App\Traits\MetaTagTrait::saveMetaTag), the same in every form.
    $data: the model being edited, or $type: its class on add forms. $heading: false inside a box of its own.
--}}
@php
    $seoType = isset($data) ? get_class($data) : $type;
    $seoDefaults = \App\Libraries\Seo::MODELS[$seoType];
    $seoMeta = isset($data) ? $data->metaTag : null;
    $seoIndex = (string) old('meta_index', optional($seoMeta)->no_index === null ? '' : (int) $seoMeta->no_index);
@endphp
<div class="seo-fields">
    @if($heading ?? true)<h4 class="page-header" style="margin-top: 10px">سئو</h4>@endif
    <p class="help-block">
        هر فیلدی که خالی بماند مقدار پیش فرض (متن کم رنگ داخل فیلد) را می گیرد.
        <code>{brand}</code> نام فروشگاه و <code>{name}</code> نام این {{$seoDefaults['label']}} است.
        @if(! empty($seoDefaults['paginated']))در صفحه ۲ به بعد، شماره صفحه خودکار به آخر عنوان اضافه می شود.@endif
    </p>
    <div class="form-group">
        <label for="seo_flag">پیوند یکتا (فقط قسمت آخر url را شامل می شود)</label>
        <input type="text" id="seo_flag" name="flag" class="form-control" maxlength="255" value="{{old('flag', str_replace('-', ' ', (string) optional($seoMeta)->flag))}}" placeholder="خالی بماند از روی نام ساخته می شود">
        <p class="help-block">فاصله ها به خط تیره تبدیل می شوند و دو {{$seoDefaults['label']}} نمی توانند پیوند یکسان داشته باشند.</p>
    </div>
    <div class="form-group">
        <label for="seo_title" style="display: block">متا عنوان (title) <span class="seo-count pull-left text-muted" style="font-weight: normal" data-for="seo_title" data-max="60"></span></label>
        <input type="text" id="seo_title" name="meta_title" class="form-control" maxlength="191" value="{{old('meta_title', optional($seoMeta)->title)}}" placeholder="{{$seoDefaults['title']}}">
    </div>
    <div class="form-group">
        <label for="seo_description" style="display: block">متا توضیح (description) <span class="seo-count pull-left text-muted" style="font-weight: normal" data-for="seo_description" data-max="160"></span></label>
        <textarea id="seo_description" name="description" class="form-control" rows="3" maxlength="1000" placeholder="{{$seoDefaults['description']}}">{{old('description', optional($seoMeta)->description)}}</textarea>
    </div>
    <div class="form-group">
        <label for="seo_canonical">لینک canonical</label>
        <input type="url" id="seo_canonical" name="canonical" class="form-control" dir="ltr" maxlength="1000" value="{{old('canonical', optional($seoMeta)->canonical)}}" placeholder="خالی بماند آدرس خود صفحه">
    </div>
    <div class="form-group">
        <label>نمایش در نتایج گوگل (robots)</label>
        <div>
            <label class="radio-inline"><input type="radio" name="meta_index" value="" {{$seoIndex === '' ? 'checked' : ''}}> پیش فرض ({{$seoDefaults['index'] ? 'index' : 'noindex'}})</label>
            <label class="radio-inline"><input type="radio" name="meta_index" value="1" {{$seoIndex === '1' ? 'checked' : ''}}> index</label>
            <label class="radio-inline"><input type="radio" name="meta_index" value="0" {{$seoIndex === '0' ? 'checked' : ''}}> noindex (از نقشه سایت هم حذف می شود)</label>
        </div>
    </div>
    <div class="form-group">
        <label for="seo_image">تصویر اشتراک گذاری (og:image)</label>
        @if(optional($seoMeta)->image)
            <div style="margin-bottom: 6px">
                <img src="{{\App\Libraries\Helper::image($seoMeta->image)}}" alt="" style="max-width: 240px; max-height: 126px; border-radius: 6px">
                <label style="font-weight: normal; margin-right: 8px"><input type="checkbox" name="meta_image_remove" value="1"> حذف تصویر</label>
            </div>
        @endif
        <input type="file" id="seo_image" name="meta_image" accept=".jpg,.jpeg,.png,.webp">
        <p class="help-block">خالی بماند تصویر خود {{$seoDefaults['label']}} (یا تصویر پیش فرض سایت) استفاده می شود؛ اندازه پیشنهادی ۱۲۰۰×۶۳۰.</p>
    </div>
</div>
<script>
    // rough length guide: Google cuts titles near 60 and descriptions near 160 characters
    document.querySelectorAll('.seo-fields .seo-count').forEach(function(counter){
        var field = document.getElementById(counter.getAttribute('data-for')), max = +counter.getAttribute('data-max');
        function update(){
            var length = (field.value || field.placeholder).length;
            counter.textContent = length + ' / ' + max + ' کاراکتر';
            counter.style.color = length > max ? '#dd4b39' : '';
        }
        field.addEventListener('input', update);
        update();
    });
</script>
