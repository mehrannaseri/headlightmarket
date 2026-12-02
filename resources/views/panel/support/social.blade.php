@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
    <div class="row">
        <div class="col-md-12">
            <button type="button" data-target="#add_social" data-toggle="modal" class="btn btn-success">افزودن</button>
            <div class="box">
                <div class="box-body table-responsive">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>نام</th>
                            <th>لینک</th>
                            <th>آیکون</th>
                            <th></th>
                        </tr>
                        @foreach($socials as $item)
                            <tr>
                                <td>{{$item->id}}</td>
                                <td>{{$item->name}}</td>
                                <td>{{$item->link}}</td>
                                <td><img src="{{ App\Libraries\Helper::image($item->icon)}}" width="50" height="50"></td>
                                <td>
                                    <a href="{{asset('panel/support/social/remove/'.$item->id)}}" class="btn-sm btn-danger"><i class="fa fa-remove"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>
                <div class="box-footer clearfix">
                    {{$socials->links('pagination::bootstrap-4')}}
                </div>
            </div>
        </div>
    </div>
    </section>
    <div class="modal  fade" id="add_social">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">افزودن شبکه</h4>
                </div>
                <div class="modal-body">
                    <form action="{{asset('panel/support/social/save')}}" method="post" enctype="multipart/form-data">
                        {{csrf_field()}}
                        <div class="form-group">
                            <label for="exampleInputFile">نام</label>
                            <input type="text" id="price" name="name">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputFile">لینک</label>
                            <input type="text" id="discount" name="link" placeholder="">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputFile">آیکن</label>
                            <input type="file" id="expire" name="icon">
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

@stop
