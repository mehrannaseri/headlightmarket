@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <div class="row">
        <div class="col-md-12">
            <div class="box">
                <form action="{{asset('panel/categories/update/'.$category->id)}}" role="form" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="box-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1">عنوان</label>
                            <input type="text" name="title" value="{{$category->title}}" class="form-control" id="exampleInputEmail1" placeholder="">
                        </div>
                        <div class="form-group">
                            <label>پرنت</label>
                            <select name="parent" class="form-control">
                                <option disabled selected hidden>Select</option>
                                <option value="0">بدون پرنت</option>
                                @foreach($cats as $cat)
                                    <option {{$category->parent_id == $cat->id ? 'selected' : ''}} value="{{$cat->id}}">{{$cat->title}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputFile">عکس</label>
                            <input type="file" name="image" id="exampleInputFile">
                            <img src="{{\App\Libraries\Helper::image($category->file->url)}}" width="70" height="70">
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

@stop
