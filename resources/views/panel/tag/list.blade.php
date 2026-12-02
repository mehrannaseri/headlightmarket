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
                            <th>لینک در صفحه بلاگ</th>
                            <th>نمایش در منو</th>
                            <th>وضعیت</th>
                            <th>متن سئو</th>
                            <th></th>
                        </tr>
                        @foreach($tags as $item)
                            <tr>
                                <td>{{$item->id}}</td>
                                <td><a href="{{\App\Libraries\Helper::link($item)}}" target="_blank">{{$item->title}}</a></td>
                                <td><a href="{{\App\Libraries\Helper::link($item, 1)}}" target="_blank">{{$item->title}}</a></td>
                                <td>
                                    <input type="checkbox" id="show_menu{{$item->id}}" onclick="showMenu('{{$item->id}}')" {{$item->in_menu == 1 ? 'checked' : ''}}>
                                </td>
                                <td>{!! $item->status == 1 ? '<span class="label label-success">فعال</span>' : '<span class="label label-warning">غیر فعال</span>' !!}</td>
                                <td>{!! $item->seo_text != NULL ? '<span class="label label-success">دارد</span>' : '<span class="label label-warning">ندارد</span>' !!}</td>
                                <td>
                                    <a href="{{asset('panel/tags/edit/page/'.$item->id)}}" class="btn-sm btn-info"><i class="fa fa-edit"></i></a>
                                    @if($item->status == 1)
                                        <a href="{{asset('panel/tags/remove/page/'.$item->id)}}" class="btn-sm btn-warning"><i class="fa fa-remove"></i></a>
                                    @else
                                        <a href="{{asset('panel/tags/active/page/'.$item->id)}}" class="btn-sm btn-success"><i class="fa fa-check"></i></a>
                                    @endif
                                    <a href="{{asset('panel/seo/tag/'.$item->id)}}" class="btn-sm btn-default"><i class="fa fa-text-width"></i></a>
                                    <a href="{{asset('panel/schema/Tag/'.$item->id)}}" class="btn-sm btn-primary"><i class="fa fa-question"></i></a>
                                    <a href="{{asset('panel/tags/delete/page/'.$item->id)}}" class="btn-sm btn-danger"><i class="fa fa-trash"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>
                <div class="box-footer clearfix">
                    {{$tags->links('pagination::bootstrap-4')}}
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
            url:'{{asset('panel/tags/menu')}}',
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
