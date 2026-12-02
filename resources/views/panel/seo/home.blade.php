@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <div class="row">
        <div class="col-md-12">
            <div class="box">
                <h3 class="box-title">تنظیمات سئو صفحه اصلی</h3>
                <form action="{{asset('panel/setting/home')}}" role="form" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="box-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1">تگ عنوان</label>
                            <input type="text" name="title" value="{{$meta_tag ? $meta_tag->title : old('title')}}" class="form-control" id="exampleInputEmail1" placeholder="">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">تگ توضیحات</label>
                            <input type="text" name="description" value="{{$meta_tag ? $meta_tag->description : old('description')}}" class="form-control" id="exampleInputEmail1" placeholder="">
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
@include('panel.part.filelist', ['type' => 'radio', 'size' => [400]])
<!-- ./wrapper -->
@section('js')
<script>
    $(function () {
        CKEDITOR.replace('editor1');
    })
</script>
@stop
