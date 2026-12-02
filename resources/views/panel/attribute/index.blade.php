@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box">
                <button type="button" data-target="#add" data-toggle="modal" class="btn btn-default">جدید</button>
                <div class="box-body table-responsive">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>عنوان</th>
                            <th></th>
                        </tr>
                        @foreach($attributes as $item)
                            <tr>
                                <td>{{$item->id}}</td>
                                <td>{{$item->name}}</td>
                                <td>
                                    <a href="#" onclick="edit('#edit', '{{$item}}', '{{asset('panel/attributes/update/'.$item->id)}}')" class="btn-sm btn-info"><i class="fa fa-edit"></i></a>
                                    <a href="#" onclick="getValues('#value', '{{asset('panel/values/save/'.$item->id)}}', '{{asset('panel/values/add/'.$item->id)}}')" class="btn-sm btn-default"><i class="fa fa-tags"></i></a>
                                    @if($item->deleted_at == NULL)
                                        <a href="{{asset('panel/attributes/remove/'.$item->id)}}" class="btn-sm btn-danger"><i class="fa fa-remove"></i></a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>
                <div class="box-footer clearfix">
{{--                    {{$attributes->links('pagination::bootstrap-4')}}--}}
                </div>
            </div>
        </div>
    </div>
    </section>
    <div class="modal  fade" id="add">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">افزودن</h4>
                </div>
                <div class="modal-body">
                    <form id="" action="{{asset('panel/attributes/save')}}" method="post">
                        {{csrf_field()}}
                        <div class="form-group">
                            <label for="exampleInputFile">عنوان ویژگی</label>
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
    <div class="modal  fade" id="edit">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">تغییر</h4>
                </div>
                <div class="modal-body">
                    <form id="edit_form" action="" method="post">
                        {{csrf_field()}}
                        <div class="form-group">
                            <label for="exampleInputFile">عنوان ویژگی</label>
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
    <div class="modal  fade" id="value">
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
                    <form id="value_form" action="" method="post">
                        {{csrf_field()}}
                        <div class="form-group">
                            <label for="exampleInputFile">عنوان ویژگی</label>
                            <input type="text" value="" id="title_value" name="title">
                        </div>
                        <div class="form-group">
                            <button type="button" onclick="saveData()" class="btn btn-success pull-right">ذخیره</button>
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
        var add_value_url;
        function open_modal(modal) {

            $(modal).modal('show');
        }

        function edit(modal, item, url){
            item = JSON.parse(item);
            $('#title').val(item.name);
            document.getElementById('edit_form').action = url;
            open_modal(modal);
        }

        function getValues(modal, url, get_url){
            $.ajax({url: get_url, success: function(result){
                document.getElementById('values_area').innerHTML = result;
            }});
            document.getElementById('value_form').action = url;
            add_value_url = url;
            open_modal(modal);
        }

        function edit_value(modal, item, url){
            item = JSON.parse(item);
            $("#title_value").val(item.value);
            document.getElementById('value_form').action = url+'/'+item.id;
            open_modal(modal);

        }

        function saveData(){
            var formData = new FormData();
            formData.append('title', $("#title_value").val());

            $.ajax({
                type: 'POST',
                url:  document.getElementById('value_form').action,
                data: formData,
                success: function (result) {
                    if (result.class === 'success'){
                        $("#title_value").val('');
                        document.getElementById('values_area').innerHTML = result.data;
                        document.getElementById('value_form').action = add_value_url;
                    }

                    $.notify(
                        result.msg,
                        result.class,
                        { position:"right" }
                    );
                },
                cache: false,
                contentType: false,
                processData: false
            })
        }

    </script>
@stop
