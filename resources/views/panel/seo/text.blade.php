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
                            <div class="form-group">
                                <input type="hidden" name="images" id="images" value="{{@$model->seo_text->file_id}}">
                                <button type="button" data-target="#select_file" data-toggle="modal" class="btn btn-default">انتخاب عکس</button>
                            </div>
                            <img src="{{@\App\Libraries\Helper::image(optional($model->seo_text->file)->url)}}" width="70" height="70">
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
    @include('panel.part.filelist', ['id' => @$model->seo_text->file_id, 'type' => 'radio', 'size' => [1181]])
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
