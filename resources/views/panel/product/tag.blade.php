@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <div class="row">
        <div class="col-md-12">
            <div class="box">
                <h3>{{$product->name}}</h3>
                <form action="{{asset('panel/products/tag')}}" role="form" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <input type="hidden" name="product" value="{{$product->id}}">
                    <div class="box-body">
                        <div class="form-group">
                            @foreach($tags as $tag)
                                <div class="values col-sm-2">
                                    <label>
                                        <input name="tag[]" value="{{$tag->id}}" type="checkbox" {{(in_array($tag->id, $p_tags) ? 'checked' : '')}}>
                                        {{$tag->title}}
                                    </label>
                                </div>
                            @endforeach

                        </div>
                    </div>
                    <!-- /.box-body -->

                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary">ارسال</button>
                        <button type="button" data-target="#add_new" data-toggle="modal" class="btn btn-default">جدید</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </section>
    <div class="modal  fade" id="add_new">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">تغییر</h4>
                </div>
                <div class="modal-body">
                    <div  id="values_area">

                    </div>
                    <form id="" action="{{asset('panel/tags/save')}}" method="post">
                        {{csrf_field()}}
                        <div class="form-group">
                            <label for="exampleInputFile">عنوان ویژگی</label>
                            <input type="text" value="" id="" name="title">
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-success pull-right">ذخیره</button>
                        </div>
                    </form>


                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">خروج</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
@stop
<!-- ./wrapper -->
@section('js')
<script>
</script>
@stop
