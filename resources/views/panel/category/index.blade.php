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
                            <th>عکس</th>
                            <th>پرنت</th>
                            <th>نمایش در منو</th>
                            <th>دسته منتخب</th>
                            <th title="در «نوع قطعه» جستجوی خودروی صفحه اصلی نمایش داده شود؛ زیردسته ها هم شامل می شوند">جستجوی خودرو</th>
                            <th title="محصولات این دسته به سبد خرید اضافه و آنلاین پرداخت می شوند؛ در غیر این صورت فقط «تماس بگیرید» نمایش داده می شود">خرید آنلاین</th>
                            <th>متن سئو</th>
                            <th></th>
                        </tr>
                        @foreach($categories as $item)
                            <tr>
                                <td>{{$item->id}}</td>
                                <td><a href="{{\App\Libraries\Helper::link($item)}}" target="_blank"> {{$item->title}}</a></td>
                                <td><img src="{{@\App\Libraries\Helper::image($item->file->data->url)}}" width="30" height="30"></td>
                                <td>{{optional($item->parent)->title}}
                                </td>
                                <td>
                                    <input type="checkbox" id="show_menu{{$item->id}}" onclick="showMenu('{{$item->id}}')" {{$item->in_menu == 1 ? 'checked' : ''}}>
                                </td>
                                <td>
                                    <input type="checkbox" id="selected{{$item->id}}" onclick="Selected('{{$item->id}}')" {{$item->selected == 1 ? 'checked' : ''}}>
                                </td>
                                <td>
                                    <input type="checkbox" id="finder{{$item->id}}" onclick="toggleFinder('{{$item->id}}')" {{$item->in_finder == 1 ? 'checked' : ''}}>
                                </td>
                                <td>
                                    <input type="checkbox" id="online{{$item->id}}" onclick="toggleFlag('online', '{{asset('panel/categories/online-pay')}}', '{{$item->id}}')" {{$item->online_pay == 1 ? 'checked' : ''}}>
                                </td>
                                <td>{!! $item->seo_text != NULL ? '<span class="label label-success">دارد</span>' : '<span class="label label-warning">ندارد</span>' !!}</td>
                                <td>
                                    <a href="{{asset('panel/categories/edit/'.$item->id)}}" class="btn-sm btn-info"><i class="fa fa-edit"></i></a>
                                    @if($item->deleted_at == NULL)
                                        <a href="{{asset('panel/categories/remove/'.$item->id)}}" class="btn-sm btn-danger"><i class="fa fa-remove"></i></a>
                                    @else
                                        <a href="{{asset('panel/categories/active/'.$item->id)}}" class="btn-sm btn-success"><i class="fa fa-check"></i></a>
                                    @endif
                                    <a href="{{asset('panel/seo/category/'.$item->id)}}" class="btn-sm btn-default"><i class="fa fa-text-width"></i></a>
                                    <a href="{{asset('panel/schema/Category/'.$item->id)}}" class="btn-sm btn-primary"><i class="fa fa-question"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>
                <div class="box-footer clearfix">
                    {{$categories->links('pagination::bootstrap-4')}}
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
                    data.status,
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
                    data.status,
                    { position:"right" }
                );
            }
        });
    }
    function toggleFinder(id){
        toggleFlag('finder', '{{asset('panel/categories/finder')}}', id);
    }
    function toggleFlag(prefix, url, id){
        $.ajax({
            type:'POST',
            dataType: 'json',
            url: url,
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            data: {'id' : id, 'status' : document.getElementById(prefix+id).checked ? 1 : 0},
            success:function(data) {
                $.notify(data.msg, data.status, { position:"right" });
            }
        });
    }
</script>
@stop
