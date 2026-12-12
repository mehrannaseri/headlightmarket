{{-- The SEO fields (panel.part.meta_tags) in a box of their own; takes the same $data or $type --}}
@include('panel.part.form-styles')
<div class="box seo-box">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-search"></i>سئو (پیوند یکتا و متاتگ ها)</h3>
        <small>فقط روی آدرس صفحه، نتایج گوگل و پیش نمایش لینک در شبکه های اجتماعی اثر دارد.</small>
        <div class="box-tools pull-left"><button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button></div>
    </div>
    <div class="box-body">
        @include('panel.part.meta_tags', ['heading' => false])
    </div>
</div>
