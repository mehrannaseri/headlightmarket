@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <div class="row">
        <div class="col-md-12">
            <div class="box">
                <h3>{{$product->name}}</h3>
                <form action="{{asset('panel/products/description/'.$product->id)}}" role="form" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="box-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1">توضیحات بیشتر محصول</label>
                            <textarea id="editor1" name="text" cols="40">{{optional($product->advantage)->explain}}</textarea>
                        </div>
                    </div>
                    <!-- /.box-body -->

                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary">ارسال</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </section>
    @include('panel.part.filelist', ['id' => @$category->seo_text->file_id, 'type' => 'radio', 'size' => [1181]])
@stop
<!-- ./wrapper -->
@section('js')
    <script>
        $(function () {
            CKEDITOR.replace('editor1');
        })
    </script>
@stop
