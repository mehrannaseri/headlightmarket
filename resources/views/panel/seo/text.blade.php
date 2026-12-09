@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <div class="row">
        <div class="col-md-12">
            <div class="box">
                <h3>{{$model->title}}</h3>
                <form action="{{asset('panel/seo/text/'.$model->id)}}" role="form" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <input type="hidden" name="model" value="{{$type}}">
                    <div class="box-body">
                        <div class="form-group">
                            <label>عکس</label>
                            @include('panel.part.media-picker', ['name' => 'images', 'preset' => [1181, 280], 'selected' => [@$model->seo_text->file_id]])
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">من بالایی</label>
                            <textarea id="summary" name="summary" cols="40">{{optional($model->seo_text)->summary}}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">متن سئو</label>
                            <textarea id="editor1" name="text" cols="40">{{optional($model->seo_text)->text}}</textarea>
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
@stop
<!-- ./wrapper -->
@section('js')
    <script>
        $(function () {
            CKEDITOR.replace('editor1');
            CKEDITOR.replace('summary');
        })
    </script>
@stop
