@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <div class="row">
        <div class="col-md-12">
            <div class="box">
                <form action="{{asset('panel/categories/save')}}" role="form" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="box-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1">عنوان</label>
                            <input type="text" name="title" value="{{old('title')}}" class="form-control" id="exampleInputEmail1" placeholder="">
                        </div>
                        <div class="form-group">
                            <label>پرنت</label>
                            <select name="parent" class="form-control">
                                <option disabled selected hidden>Select</option>
                                @foreach($cats as $cat)
                                    <option value="{{$cat->id}}">{{$cat->title}}</option>
                                @endforeach
                            </select>
                        </div>
                        @include('panel.part.meta_tags')
                        <div class="form-group">
                            <input type="hidden" name="images" id="images">
                            <button type="button" data-target="#select_file" data-toggle="modal" class="btn btn-default">انتخاب عکس</button>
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
    @include('panel.part.filelist', ['type' => 'radio'])
@stop
<!-- ./wrapper -->
@section('js')

@stop
