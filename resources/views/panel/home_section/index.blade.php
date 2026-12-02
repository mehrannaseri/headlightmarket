@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="box-body table-responsive">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>عنوان</th>
                            <th>موقعیت نمایش</th>
                            <th></th>
                        </tr>
                        @foreach($sections as $item)
                            <tr>
                                <td>{{$item->id}}</td>
                                <td>{{$item->title}}</td>
                                <td>{{$item->position}}</td>
                                <td>
                                    <a href="{{asset('panel/home-sections/edit/'.$item->id)}}" class="btn-sm btn-info"><i class="fa fa-edit"></i></a>

                                    <a href="{{asset('panel/home-sections/remove/'.$item->id)}}" class="btn-sm btn-danger"><i class="fa fa-remove"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    </div>
    </section>
@stop
<!-- ./wrapper -->
@section('js')
<script>
    function showMenu(id){
        var status = 0;
        if(document.getElementById('show_menu'+id).checked == true){
            status = 1;
        }
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type:'POST',
            dataType: 'json',
            url:'{{asset('panel/categories/menu')}}',
            data: {'id' : id, 'status' : status},
            success:function(data) {
                $.notify(
                    data.msg,
                    result.status,
                    { position:"right" }
                );
            }
        });
    }
    function Selected(id){
        var status = 0;
        if(document.getElementById('selected'+id).checked == true){
            status = 1;
        }
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type:'POST',
            dataType: 'json',
            url:'{{asset('panel/categories/selected')}}',
            data: {'id' : id, 'status' : status},
            success:function(data) {
                $.notify(
                    data.msg,
                    result.status,
                    { position:"right" }
                );
            }
        });
    }
</script>
@stop
