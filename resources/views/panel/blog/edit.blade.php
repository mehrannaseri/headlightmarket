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
                            <label>عکس مقاله</label>
                            @include('panel.part.media-picker', ['name' => 'images', 'selected' => [optional($blog->file)->id]])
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
<!-- ./wrapper -->
@section('js')
<script>
    $(function () {
        CKEDITOR.replace('editor1');
    })
</script>
@stop
