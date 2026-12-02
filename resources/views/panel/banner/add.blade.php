@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <div class="row">
        <div class="col-md-12">
            <div class="box">
                <form action="{{asset('panel/banners/save')}}" role="form" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="box-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1">نوع</label>
                            <select name="type" class="form-control">
                                <option disabled selected hidden>Select</option>
                                <option value="slide">Slide</option>
                                <option value="banner">Banner</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="show_on_mobile51">نمایش اسلاید در سایت‌ها</label>
                            <select name="show_on_mobile51" id="show_on_mobile51" class="form-control">
                                <option value="1" {{old('show_on_mobile51', '1') == '1' ? 'selected' : ''}}>موبوپلاس و موبایل ۵۱</option>
                                <option value="0" {{old('show_on_mobile51') === '0' ? 'selected' : ''}}>فقط موبوپلاس</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>موقعیت</label>
                            <select name="position" class="form-control">
                                <option disabled selected hidden>Select</option>
                                <option value="top">Top</option>
                                <option value="middle-right">middle-right</option>
                                <option value="middle-center">middle-center</option>
                                <option value="middle-left">middle-left</option>
                                <option value="bottom">bottom</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>گروه</label>
                            <select onchange="show_model(this.value)" name="model_type" class="form-control">
                                <option disabled selected hidden>Select</option>
                                <option value="Product">product</option>
                                <option value="Category">category</option>
                            </select>
                        </div>
                        <div class="form-group" id="group_Product" style="display:none">
                            <label>انتخاب محصول</label>
                            <select name="model_id" class="form-control">
                                <option disabled selected hidden>Select</option>
                                @foreach($products as $item)
                                    <option value="{{$item->id}}">{{$item->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group" id="group_Category" style="display:none">
                            <label>انتخاب دسته</label>
                            <select name="model_id" class="form-control">
                                <option disabled selected hidden>Select</option>
                                @foreach($categories as $item)
                                    <option value="{{$item->id}}">{{$item->title}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <input type="hidden" name="images" id="images">
                            <button type="button" data-target="#select_file" data-toggle="modal" class="btn btn-default">انتخاب عکس</button>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">متن alt عکس</label>
                            <input type="text" name="alternate" value="{{old('alternate')}}" class="form-control" id="exampleInputEmail1" placeholder="">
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
<script>
    function show_model(model){
        if(model === 'product'){
            document.getElementById('group_Category').style.display = 'none';
        }
        else{
            document.getElementById('group_Product').style.display = 'none';
        }
        document.getElementById('group_'+model).style.display = 'block';
    }
</script>
@stop
