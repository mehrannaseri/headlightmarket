@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box">
                <button type="button" data-target="#add_new" data-toggle="modal" class="btn btn-default">جدید</button>
                <div class="box-body table-responsive">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>عنوان</th>
                            <th></th>
                        </tr>
                        @foreach($titles as $item)
                            <tr>
                                <td>{{$item->id}}</td>
                                <td>{{$item->title}}</td>
                                <td>
                                    <a href="#" onclick="edit('{{$item->id}}', '{{$item->title}}', '{{asset('panel/title/update')}}')" class="btn-sm btn-info"><i class="fa fa-edit"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>
                <div class="box-footer clearfix">
                    {{$titles->links('pagination::bootstrap-4')}}
                </div>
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
                    <form id="form_title" action="{{asset('panel/title/save')}}" method="post">
                        {{csrf_field()}}
                        <input type="hidden" id="id" value="" name="id" />
                        <div class="form-group">
                            <label for="exampleInputFile">عنوان</label>
                            <input type="text" value="" id="title" name="title">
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
    function edit(id, title, url){
        document.getElementById('form_title').action = url;
        document.getElementById('title').value = title;
        document.getElementById('id').value = id;
        $('#add_new').modal('show');
    }
</script>
@stop
