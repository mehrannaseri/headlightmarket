@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <div class="row">
        <div class="col-md-12">
            <div class="box">
                <form action="{{asset('panel/products/save')}}" role="form" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="box-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1">عنوان</label>
                            <input type="text" name="title" value="{{old('title')}}" class="form-control" id="exampleInputEmail1" placeholder="">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">مدل</label>
                            <input type="text" name="model" value="{{old('model')}}" class="form-control" id="exampleInputEmail1" placeholder="">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">تعداد موجود در انبار</label>
                            <span style="font-size: 12px; color:red">وارد کردن صفر به معنی ناموجود</span>
                            <input type="text" name="quantity" value="{{old('quantity')}}" class="form-control" id="exampleInputEmail1" placeholder="">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">جزئیات</label>
                            <textarea id="editor1" name="detail" cols="40">{{old('detail')}}</textarea>
                        </div>
                        <div class="form-group">
                            <label>دسته بندی</label>
                            <select dir="rtl" name="category[]" multiple class="form-control select2">
                                <option disabled hidden>Select</option>
                                @foreach($cats as $cat)
                                    <option {{old('category') == $cat->id ? 'selected' : ''}} value="{{$cat->id}}">{{$cat->title}}</option>
                                @endforeach
                            </select>
                        </div>
                        @include('panel.product.fitment')
                        <div class="form-group">
                            <input type="hidden" name="images" id="images" value="">
                            <button type="button" data-target="#select_file" data-toggle="modal" class="btn btn-default">انتخاب عکس</button>
                        </div>
                        @include('panel.part.meta_tags')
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
    @include('panel.part.filelist', ['type' => 'checkbox', 'size' => [400,800]])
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
