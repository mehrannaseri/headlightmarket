@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <div class="row">
        <div class="col-md-12">
            <div class="box">
                <form action="{{route('save-home-section')}}" role="form" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="box-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1">عنوان</label>
                            <input type="text" name="title" value="{{old('title')}}" class="form-control" id="exampleInputEmail1" placeholder="">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">موقعیت نمایش</label>
                            <select  name="position" class="form-control">
                                @foreach($free_positions as $position)
                                    <option value="{{$position}}">{{$position}}</option>
                                @endforeach
                            </select>
                            <span>
                                پوزیشن های اشغال شده : {{implode(',', $busy_positions)}}
                            </span>
                        </div>
                        <div class="form-group">
                            <label>انتخاب محتوای سکشن</label>
                            <select  name="contents[]" multiple="multiple" class="form-control select2">
                                @foreach($products as $product)
                                    <option value="{{$product->id}}">{{$product->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <!-- /.box-body -->

                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary">ذخیره</button>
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
    $(".select2").select2({
        placeholder: 'حداقل 6 محصول انتخاب کنید',
        dir: "rtl",
    });
</script>
@stop
