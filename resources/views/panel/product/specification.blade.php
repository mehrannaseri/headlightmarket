@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <div class="row">
        <div class="col-md-12">
            <div class="box">
                <h3>{{$product->name}}</h3>
                <div class="box-body table-responsive">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>کلید</th>
                            <th>مقدار</th>
                            <th></th>
                        </tr>
                        @foreach($product->specifications as $item)
                            <tr>
                                <td>{{$item->id}}</td>
                                <td>{{$item->key}}</td>
                                <td>{{$item->value}}</td>
                                <td>
                                    <a href="{{asset('panel/specification/remove/'.$item->id)}}" class="btn-sm btn-danger"><i class="fa fa-remove"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>
                <form>
                    <div class="box-footer">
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
                    <h4 class="modal-title">افزودن</h4>
                </div>
                <div class="modal-body">
                    <div  id="values_area">

                    </div>
                    <form id="" action="{{asset('panel/specification/save')}}" method="post">
                        {{csrf_field()}}
                        <input type="hidden" value="{{$product->id}}" name="product" />
                        <div class="form-group">
                            <label for="exampleInputFile">انتخاب عنوان</label>
                            <select name="title">
                                <option disabled selected hidden>Select</option>
                                @foreach($titles as $title)
                                    <option value="{{$title->id}}">{{$title->title}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputFile">کلید</label>
                            <input type="text" value="" id="" name="key">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputFile">مقدار</label>
                            <input type="text" value="" id="" name="value">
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
