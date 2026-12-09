@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">کتابخانه فایل ها (عکس و فیلم)</h3>
                <button class="btn btn-default btn-sm pull-left" data-toggle="modal" data-target="#sizes"><i class="fa fa-crop"></i> مدیریت سایز عکس ها</button>
            </div>
            <div class="box-body" style="padding: 0">
                <p class="help-block" style="padding: 12px 16px 0; margin: 0">
                    فایل ها را اینجا یا مستقیم در فرم هر بخش (محصول، دسته بندی، بنر، مقاله) آپلود کنید.
                    با انتخاب «اندازه عکس»، عکس بدون کشیدگی در آن اندازه و روی زمینه ی سفید ذخیره می شود. فایلی که جایی استفاده شده قابل حذف نیست.
                </p>
                <div data-mm-manager class="mm-page"></div>
            </div>
        </div>
    </section>
    <div class="modal  fade" id="sizes">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">افزودن سایز عکس جدید</h4>
                </div>
                <div class="modal-body">
                    <div>
                        <div class="box-body table-responsive">
                            <table class="table table-bordered">
                                <tr>
                                    <th style="width: 10px">#</th>
                                    <th>عنوان</th>
                                    <th>سایز</th>
                                    <th></th>
                                </tr>
                                @foreach($sizes as $item)
                                    <tr>
                                        <td>{{$item->id}}</td>
                                        <td>{{$item->name}}</td>
                                        <td>{{$item->height.' * '.$item->width}}</td>
                                        <td>
                                            <a onclick="setEdit('{{$item}}')" class="btn-sm btn-info"><i class="fa fa-edit"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                        </div>
                    </div>
                    <form action="{{asset('panel/files/size')}}" method="post">
                        {{csrf_field()}}
                        <input type="hidden" value="0" id="size_id" name="id">
                        <div class="form-group">
                            <label for="exampleInputFile">نام</label>
                            <input type="text" id="name" name="name">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputFile">عرض</label>
                            <input type="text" id="width" name="width" placeholder="">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputFile">طول</label>
                            <input type="text" id="height" name="height">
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
    @include('panel.part.media-assets')
@stop
<!-- ./wrapper -->
@section('js')
<script>
    function setEdit(item) {
        item = JSON.parse(item);
        document.getElementById('size_id').value = item.id;
        document.getElementById('name').value = item.name;
        document.getElementById('width').value = item.width;
        document.getElementById('height').value = item.height;
    }
</script>
@stop
