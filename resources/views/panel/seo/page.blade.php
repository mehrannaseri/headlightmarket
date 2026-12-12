@extends('panel.part.master')

@section('css')
    <style>
        .seo-count { float: left; font-size: 12px; color: #8a8f98; }
        .seo-count.is-long { color: #dd4b39; }
        .seo-vars code { margin-left: 6px; }
    </style>
@stop

@section('content')
    <section class="content">
    <div class="row">
        <div class="col-md-8">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">سئو صفحه «{{$page['label']}}»</h3>
                    <a href="{{asset('panel/setting')}}" class="btn btn-default btn-sm pull-left"><i class="fa fa-arrow-left"></i> بازگشت</a>
                </div>
                <form action="{{asset('panel/setting/page/'.$key)}}" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="box-body">
                        <p class="help-block seo-vars">
                            هر فیلدی که خالی بماند مقدار پیش فرض (متن کم رنگ داخل فیلد) را می گیرد. این عبارت ها هنگام نمایش جایگزین می شوند:
                            <br><code>{brand}</code> نام فروشگاه ({{config('setting.brand.name')}})
                            @foreach($page['vars'] ?? [] as $name => $label)
                                <br><code>{{'{'.$name.'}'}}</code> {{$label}}
                            @endforeach
                            @if(! empty($page['paginated']))
                                <br>در صفحه ۲ به بعد، شماره صفحه خودکار به آخر عنوان اضافه می شود.
                            @endif
                        </p>

                        <div class="form-group">
                            <label for="seo_title">عنوان (title) <span class="seo-count" data-for="seo_title" data-max="60"></span></label>
                            <input type="text" id="seo_title" name="title" class="form-control" maxlength="191" value="{{old('title', optional($metaTag)->title)}}" placeholder="{{$page['title']}}">
                        </div>
                        <div class="form-group">
                            <label for="seo_description">توضیحات (meta description) <span class="seo-count" data-for="seo_description" data-max="160"></span></label>
                            <textarea id="seo_description" name="description" class="form-control" rows="3" maxlength="1000" placeholder="{{$page['description'] ?: 'بدون توضیحات'}}">{{old('description', optional($metaTag)->description)}}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="seo_canonical">لینک canonical</label>
                            <input type="url" id="seo_canonical" name="canonical" class="form-control" dir="ltr" maxlength="1000" value="{{old('canonical', optional($metaTag)->canonical)}}" placeholder="{{$page['path'] ? url(urldecode(strtok($page['path'], '?'))) : 'آدرس خود صفحه'}}">
                            <p class="help-block">خالی بماند آدرس خود صفحه canonical می شود.</p>
                        </div>
                        <div class="form-group">
                            <label>نمایش در نتایج گوگل (robots)</label>
                            @php $index = old('index', optional($metaTag)->no_index === null ? '' : (string) (int) $metaTag->no_index); @endphp
                            <div>
                                <label class="radio-inline"><input type="radio" name="index" value="" {{$index === '' ? 'checked' : ''}}> پیش فرض ({{$page['index'] ? 'index' : 'noindex'}})</label>
                                <label class="radio-inline"><input type="radio" name="index" value="1" {{$index === '1' ? 'checked' : ''}}> index</label>
                                <label class="radio-inline"><input type="radio" name="index" value="0" {{$index === '0' ? 'checked' : ''}}> noindex</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="seo_image">تصویر اشتراک گذاری (og:image)</label>
                            @if(optional($metaTag)->image)
                                <div style="margin-bottom: 6px">
                                    <img src="{{App\Libraries\Helper::image($metaTag->image)}}" alt="" style="max-width: 240px; max-height: 126px; border-radius: 6px">
                                    <label style="font-weight: normal; margin-right: 8px"><input type="checkbox" name="remove_image" value="1"> حذف تصویر</label>
                                </div>
                            @endif
                            <input type="file" id="seo_image" name="image" accept=".jpg,.jpeg,.png,.webp">
                            <p class="help-block">تصویری که هنگام اشتراک لینک در شبکه های اجتماعی نمایش داده می شود؛ اندازه پیشنهادی ۱۲۰۰×۶۳۰. خالی بماند تصویر پیش فرض سایت استفاده می شود.</p>
                        </div>
                    </div>
                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary">ذخیره</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </section>
@stop

@section('js')
    <script>
        // rough length guide: Google cuts titles near 60 and descriptions near 160 characters
        document.querySelectorAll('.seo-count').forEach(function(counter){
            var field = document.getElementById(counter.getAttribute('data-for')), max = +counter.getAttribute('data-max');
            function update(){
                var length = (field.value || field.placeholder).length;
                counter.textContent = length + ' / ' + max + ' کاراکتر';
                counter.classList.toggle('is-long', length > max);
            }
            field.addEventListener('input', update);
            update();
        });
    </script>
@stop
