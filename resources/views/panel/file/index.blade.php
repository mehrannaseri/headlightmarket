@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
    <div class="row">

        <div class="col-md-12 col-xs-12">
            <button class="btn btn-success text-center" data-toggle="modal" data-target="#files">آپلود</button>
            <button class="btn btn-default text-center" data-toggle="modal" data-target="#sizes">مدیریت سایز عکس ها</button>
{{--            <a href="{{asset('panel/files/optimize')}}" class="btn btn-info text-center" >بهینه کردن عکس ها</a>--}}
            <div class="box">
                <div class="col-md-12">
                    <!-- Custom Tabs -->
                    <div class="nav-tabs-custom">
                        <ul class="nav nav-tabs">
                            <li class="active"><a href="#tab_1" data-toggle="tab">عکس ها</a></li>
                            <li><a href="#tab_2" data-toggle="tab">ویدیوها</a></li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane active" id="tab_1">
                                <div class="box-body table-responsive" id="image_section">
                                    @include('panel.part.image_section', ['files' => $images])
                                </div>
                                <button onclick="showMoreImages()" class="center-block">نمایش بیشتر</button>
                            </div>
                            <!-- /.tab-pane -->
                            <div class="tab-pane" id="tab_2">
                                <div class="box-body table-responsive">
                                    @foreach($videos as $file)
                                        <div title="click to copy"  onclick="copyUrl('{{$file->id}}')" onmouseout="outFunc('{{$file->id}}')" class="col-sm-3 col-xs-6 col-md-2 col-lg-1 text-center" style="display:table;cursor:pointer">
                                            <button>click here to copy</button><input type="hidden" value="{{\App\Libraries\Helper::video($file->url)}}" id="file_{{$file->id}}" >
                                            <video width="320" height="240" controls>
                                                <source src="{{\App\Libraries\Helper::video($file->url)}}" type="video/mp4">
                                                <source src="{{\App\Libraries\Helper::video($file->url)}}" type="video/ogg">
                                                Not support.
                                            </video>
                                        </div>

                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <!-- /.tab-content -->
                    </div>
                    <!-- nav-tabs-custom -->
                </div>
            </div>
        </div>
    </div>
    </section>
    <div class="modal fade" id="files">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"></h4>
                </div>
                <div class="modal-body">
                    <form action="{{asset('panel/files/save')}}" method="post" enctype="multipart/form-data">
                        {{csrf_field()}}
                        <div class="form-group">
                            <label for="exampleInputFile">افزودن عکس</label>
                            <input type="file" name="images[]" multiple="">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputFile">متن جایگزین</label>
                            <input type="text" name="alt" >
                        </div>
                        <div class="form-group">
                            <label for="exampleInputFile">انتخاب سایز</label>
                            <select name="size">
                                <option selected disabled hidden>Select use in</option>
                                @foreach($sizes as $size)
                                    <option value="{{$size->id}}">{{$size->name.'( '.$size->height.'*'.$size->width.' )'}}</option>
                                @endforeach
                            </select>
                        </div>
                        <button class="btn btn-default text-center" data-toggle="modal" data-target="#sizes">مدیریت سایز عکس ها</button>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success pull-right">آپلود</button>
                            <button type="button" class="btn btn-default pull-left" data-dismiss="modal">خروج</button>
                        </div>
                    </form>
                </div>

            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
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
@stop
<!-- ./wrapper -->
@section('js')
<script>

    var img_page = 1;

    function showMoreImages(){
        img_page++;
        var url = '<?php echo (url('/panel/files')); ?>';

        $.ajax({
            type: 'GET',
            url: url+'?page='+img_page,
            success: function (data) {
                document.getElementById('image_section').insertAdjacentHTML('beforeend', data);
            },
        })
    }

    var remove_url = '<?php echo (url('/panel/files')); ?>';

    function removeFile(id, usage_count){
        if(usage_count > 0){
            alert('فایل قابل حذف نیست');
        }
        else{
            $.ajax({
                type: 'DELETE',
                url: remove_url+'/'+id,
                success: function (data) {
                    $.notify(
                        data.msg,
                        data.status,
                        { position:"right" }
                    );
                    document.getElementById('file'+id).remove();
                },
            })
        }
    }

    function copyUrl(id) {
        var copyText = document.getElementById("file_"+id);
        copyText.type = 'text';
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        document.execCommand("copy");
        copyText.type = 'hidden';

        var tooltip = document.getElementById("myTooltip"+id);
        tooltip.innerHTML = "Copied: " + copyText.value;
    }
    function outFunc(id) {
        var tooltip = document.getElementById("myTooltip"+id);
        tooltip.innerHTML = "Copy to clipboard";
    }
</script>
<script>

    function setEdit(item) {
        item = JSON.parse(item);
        document.getElementById('size_id').value = item.id;
        document.getElementById('name').value = item.name;
        document.getElementById('width').value = item.width;
        document.getElementById('height').value = item.height;
    }
    var image_url = '{{asset(Storage::url(''))}}';
    var get_image = '{{asset('panel/products/images')}}';
    var Id = 0;

    function open_model(id){
        Id = id;
        $.ajax({
            type: 'GET',
            url: get_image+'/'+id,
            data: '',
            success: function (data) {
                document.getElementById('files_area').innerHTML = data;
            },
            cache: false,
            contentType: false,
            processData: false
        })

        $('#modal-files').modal('show');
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
