@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <div class="row">
        <div class="col-md-12">
            <div class="box">
                <form action="{{asset('panel/blog/update/'.$blog->id)}}" role="form" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="box-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1">عنوان مقاله</label>
                            <input type="text" name="title" value="{{$blog->title}}" class="form-control" id="exampleInputEmail1" placeholder="">
                        </div>
                        <div class="form-group">
                            <input type="hidden" name="images" id="images" value="{{optional($blog->file)->id}}">
                            <button type="button" data-target="#select_file" data-toggle="modal" class="btn btn-default">انتخاب عکس</button>
                            <img src="{{@\App\Libraries\Helper::image(optional($blog->file)->url)}}" width="70" height="70">
                        </div>
                        @include('panel.part.meta_tags', ['data' => $blog])
                        <div class="form-group">
                            <label for="exampleInputEmail1">متن مقاله</label>
                            <textarea id="editor1" name="detail" cols="40">{{$blog->detail}}</textarea>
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
@include('panel.part.filelist', ['type' => 'radio', 'size' => [1200, NULL], 'id' => optional($blog->file)->id])
<!-- ./wrapper -->
@section('js')
<script>
    $(function () {
        CKEDITOR.replace('editor1');
    })
</script>
@stop
