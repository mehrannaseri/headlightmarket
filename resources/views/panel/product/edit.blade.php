@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <div class="box box-solid" style="margin-bottom: 15px">
            <div class="box-header">
                <h3 class="box-title">ویرایش محصول: {{$product->name}}</h3>
                <div class="pull-left">
                    <a href="{{asset('panel/products/attribute/'.$product->id)}}" class="btn btn-warning btn-sm"><i class="fa fa-sliders"></i> ویژگی ها، قیمت و موجودی</a>
                    @if(\App\Libraries\Helper::link($product))
                        <a href="{{\App\Libraries\Helper::link($product)}}" target="_blank" class="btn btn-default btn-sm"><i class="fa fa-external-link"></i> مشاهده در سایت</a>
                    @endif
                    <a href="{{asset('panel/products')}}" class="btn btn-default btn-sm"><i class="fa fa-list"></i> لیست محصولات</a>
                </div>
            </div>
        </div>
        <form action="{{asset('panel/products/update/'.$product->id)}}" role="form" method="post" enctype="multipart/form-data">
            {{csrf_field()}}
            @include('panel.product.form', ['product' => $product])
        </form>
    </section>
@stop
<!-- ./wrapper -->
@section('js')
<script>
    $(function () {
        CKEDITOR.replace('editor1');
    });
    $(".select2").select2();
</script>
@stop
