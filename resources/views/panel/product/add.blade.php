@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <div class="box box-solid" style="margin-bottom: 15px">
            <div class="box-header">
                <h3 class="box-title">افزودن محصول</h3>
                <a href="{{asset('panel/products')}}" class="btn btn-default btn-sm pull-left"><i class="fa fa-list"></i> لیست محصولات</a>
            </div>
        </div>
        <form action="{{asset('panel/products/save')}}" role="form" method="post" enctype="multipart/form-data">
            {{csrf_field()}}
            @include('panel.product.form')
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

    // a product priced per combination gets its prices on the attributes page after saving
    (function () {
        var variable = document.getElementById('pf_variable');
        if (!variable) return;
        function apply() {
            document.getElementById('pf_price_group').style.display = variable.checked ? 'none' : '';
            document.getElementById('pf_quantity_group').style.display = variable.checked ? 'none' : '';
            document.getElementById('pf_variable_note').style.display = variable.checked ? '' : 'none';
        }
        variable.addEventListener('change', apply);
        apply();
    })();
</script>
@stop
