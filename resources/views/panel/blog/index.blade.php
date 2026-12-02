@extends('panel.part.master')

@section('css')
    <link rel="stylesheet" type="text/css" media="all" href="{{asset('dist/aqua/theme.css')}}" title="Aqua" />
    <style>
        .datepicker-plot-area{
            z-index: 9999 !important;
        }
        .calendar{
            z-index: 9999 !important;
        }
    </style>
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
                            <th>نویسنده</th>
                            <th>بازدید</th>
                            <th>تاریخ انتشار</th>
                            <th></th>
                        </tr>
                        @foreach($blogs as $item)
                            <tr>
                                <td>{{$item->id}}</td>
                                <td><a href="{{asset('blog/'.(($item->metaTag AND $item->metaTag->flag != NULL) ? $item->metaTag->flag : str_replace(' ', '-', $item->title)).'?check=true')}}" target="_blank">{{$item->title}}</a></td>
                                <td>{{$item->writer->name}}</td>
                                <td>{{$item->view}}
                                </td>
                                <td>{{$item->publication_at}}
                                </td>
                                <td>
                                    <a href="#" title="متن مقاله" onclick="open_model('{{str_replace(["\n","\t", "\r"], '', $item->detail)}}')" class="btn-sm btn-default"><i class="fa fa-text-width"></i></a>
                                    <a href="javascript:void(0)" title="تغییر تاریخ انتشار مقاله" onclick="open_date('{{$item->id}}')" class="btn-sm btn-info"><i class="fa fa-calendar"></i></a>
                                    <a title="ویرایش" href="{{asset('panel/blog/edit/'.$item->id)}}" class="btn-sm btn-success"><i class="success fa fa-edit"></i></a>
                                    <a title="افزودن تگ" href="{{asset('panel/tags/blog/'.$item->id)}}" class="btn-sm btn-default"><i class="success fa fa-tags"></i></a>
                                    @if($item->deleted_at == NULL)
                                        <a title="حذف" href="{{asset('panel/blog/remove/'.$item->id)}}" class="btn-sm btn-danger"><i class="fa fa-remove"></i></a>
                                    @else
                                        <a title="فعال کردن" href="{{asset('panel/blog/active/'.$item->id)}}" class="btn-sm btn-success"><i class="fa fa-check"></i></a>
                                    @endif
                                    <a href="{{asset('panel/schema/Blog/'.$item->id)}}" class="btn-sm btn-primary"><i class="fa fa-question"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>
                <div class="box-footer clearfix">
                    {{$blogs->links('pagination::bootstrap-4')}}
                </div>
            </div>
        </div>
    </div>
    </section>
    <div class="modal fade" id="modal-detail">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"></h4>
                </div>
                <div class="modal-body">
                    <div style="max-height: 400px; overflow: auto" class="col-xs-12" id="detail_area">

                    </div>


                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">خروج</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <div class="modal fade" id="modal-date">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">تغییر تاریخ انتشار</h4>
                </div>
                <div class="modal-body">
                    <form action="{{asset('panel/blog/publication')}}" method="post">
                        {{csrf_field()}}
                        <input type="hidden" name="blog" value="" id="blog_id" >
                        <div class="form-group">
                            <label for="exampleInputFile">تاریخ جدید</label>
                            <input type="text" id="publication_at" name="publication_at" class="form-control pull-left">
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
    @include('panel.part.filelist', ['type' => 'checkbox'])
@stop
<!-- ./wrapper -->
@section('js')
    <script type="text/javascript" src="{{asset('dist/js/jalali/jalali.js')}}"></script>

    <!-- import the calendar script -->
    <script type="text/javascript" src="{{asset('dist/js/jalali/calendar.js')}}"></script>

    <!-- import the calendar script -->
    <script type="text/javascript" src="{{asset('dist/js/jalali/calendar-setup.js')}}"></script>

    <!-- import the language module -->
    <script type="text/javascript" src="{{asset('dist/js/jalali/calendar-fa.js')}}"></script>
<script>
    $(document).ready(function () {
        Calendar.setup({
            inputField: 'publication_at',
            button: 'date_btn',
            ifFormat: '%H:%M:%S %Y-%m-%d',
            dateType: 'jalali',
            showsTime :  true,
            timeFormat  :  "24",
            weekNumbers  : false
        });
    });
    var image_url = '{{asset(Storage::url(''))}}';
    var Id = 0;

    function open_model(text){

        document.getElementById('detail_area').innerHTML = text;
        $('#modal-detail').modal('show');
    }
    function open_date(id){
        document.getElementById('blog_id').value = id;
        $('#modal-date').modal('show');
    }

    function uploadFile(url) {
        var file = document.getElementById('new_file').files[0];
        var formData = new FormData();
        formData.append('image', file);
        formData.append('product', Id);

        $.ajax({
            type: 'POST',
            url: url,
            data: formData,
            success: function (data) {
                if(data.code == 100){
                    document.getElementById('files_area').innerHTML = data.msg;
                }
                else{
                    alert(data.msg);
                }
            },
            cache: false,
            contentType: false,
            processData: false
        })
    }

    function change_price(id) {
        document.getElementById('product_id').value = id;
        $("#modal-price").modal('show');
    }
</script>
@stop
