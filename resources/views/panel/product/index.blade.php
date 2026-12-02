@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
    <div class="row">
        <div class="col-md-12">
            فیلتر :
            <div class="form-group">
                <label></label>
                <select onchange="window.location.assign('{{asset('panel/products?cat=')}}'+this.value)" name="category" class="form-control col-md-3">
                    <option disabled selected hidden>Select</option>
                    @foreach($cats as $cat)
                        <option {{((isset($_GET['cat']) AND $_GET['cat'] == $cat->id) ? 'selected' : '')}} value="{{$cat->id}}">{{$cat->title}}</option>
                    @endforeach
                </select>
            </div>
            <div class="box">
                <div class="box-body table-responsive">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>عنوان</th>
                            <th>مدل</th>
                            <th>تعداد موجود</th>
                            <th>دسته بندی ها</th>
                            <th>قیمت</th>
                            <th>تخفیف</th>
                            <th>پایان تخفیف</th>
                            <th style="width: 10px"> ترتیب نمایش <button onclick="saveSortData()">ذخیره تغیرات</button></th>
                            <th></th>
                        </tr>
                        @foreach($products as $item)
                            <tr>
                                <td>{{$item->id}}</td>
                                <td><a href="{{\App\Libraries\Helper::link($item)}}" target="_blank"> {{$item->name}}</a></td>
                                <td>{{$item->model}}</td>
                                <td>{{$item->quantity}} عدد</td>
                                <td>{{implode(',', $item->categories->pluck('title')->toArray())}}
                                </td>
                                <td>{{optional($item->price)->value != null ? number_format(optional($item->price)->value) : optional($item->price)->detail}}</td>
                                <td>{{optional($item->discount)->value. '%'}}</td>
                                <td>{{optional($item->discount)->expire_at}}</td>
                              	<td><input type="text" name="sort" class="data-sort" id="{{$item->id}}" value="{{$item->sort}}"></td>
                                <td nowrap>
                                    <a href="{{asset('panel/products/description/'.$item->id)}}"  class="btn-sm btn-warning"><i class="fa fa-file-text"></i></a>
                                    <a href="#" onclick="open_model('{{$item->id}}')" class="btn-sm btn-default"><i class="fa fa-picture-o"></i></a>
                                    <a href="#" onclick="change_price('{{$item->id}}', '{{$item->price}}')" class="btn-sm btn-info"><i class="success fa fa-money"></i></a>
                                    <a href="#" title="گارانتی" onclick="open_warranty('{{$item->id}}')" class="btn-sm btn-primary"><i class="fa fa-shield"></i></a>
                                    <a href="{{asset('panel/products/attribute/'.$item->id)}}" class="btn-sm btn-warning"><i class="fa fa-angellist"></i></a>
                                    <a href="{{asset('panel/products/edit/'.$item->id)}}" class="btn-sm btn-success"><i class="success fa fa-edit"></i></a>
                                    <a href="{{asset('panel/tags/product/'.$item->id)}}" class="btn-sm btn-default"><i class="success fa fa-tags"></i></a>
                                    <a href="{{asset('panel/specification/'.$item->id)}}" class="btn-sm btn-info"><i class="success fa fa-table"></i></a>
                                    @if($item->deleted_at == NULL)
                                        <a href="{{asset('panel/products/remove/'.$item->id)}}" class="btn-sm btn-danger"><i class="fa fa-remove"></i></a>
                                    @else
                                        <a href="{{asset('panel/products/active/'.$item->id)}}" class="btn-sm btn-success"><i class="fa fa-check"></i></a>
                                    @endif
                                    <a href="{{asset('panel/schema/Product/'.$item->id)}}" class="btn-sm btn-primary"><i class="fa fa-question"></i></a>

                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>
                <div class="box-footer clearfix">
                    {{$products->appends($_GET)->links('pagination::bootstrap-4')}}
                </div>
            </div>
        </div>
    </div>
    </section>
    <div class="modal fade" id="modal-files">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"></h4>
                </div>
                <div class="modal-body">
                    <div style="max-height: 400px; overflow: auto" class="col-xs-12" id="files_area">

                    </div>
                    <form action="{{asset('panel/products/addImage')}}" method="post">
                        {{csrf_field()}}
                        <input type="hidden" name="product" id="product" value="">
                        <div class="form-group">
                            <input type="hidden" name="images" id="images" value="">
                            <button type="button" data-target="#select_file" data-toggle="modal" class="btn btn-default">انتخاب عکس</button>
                        </div>
                        <div class="col-xs-12 box-footer">
                            <button type="submit" class="btn btn-primary">ارسال</button>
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
    <div class="modal  fade" id="modal-price">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">تغییر قیمت و تخفیف محصول</h4>
                </div>
                <div class="modal-body">
                    <form action="" method="post" id="price_form">
                        {{csrf_field()}}
                        <input type="hidden" name="product" value="" id="product_id" >
                        <div class="form-group">
                            <label for="exampleInputFile">قیمت جدید</label>
                            <input type="text" id="price" name="price" class="js-money" inputmode="numeric" autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputFile">تخفیف جدید</label>
                            <input type="text" id="discount" name="discount" placeholder="">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputFile">زمان پایان تخفیف</label>
                            <input type="text" id="expire" name="expire_at" placeholder="1398-11-11">
                        </div>
                        <div class="form-group">
                            <button onclick="updatePrice('{{asset('panel/products/price')}}')" type="button" class="btn btn-success pull-right">ذخیره</button>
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
    <div class="modal fade" id="modal-warranty">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">گارانتی محصول</h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="warranty_product_id" value="">
                    <div class="form-group">
                        <label for="warranty_text">متن گارانتی</label>
                        <textarea id="warranty_text" rows="6" class="form-control" placeholder="مثال: ۱۸ ماه گارانتی شرکتی"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">خروج</button>
                    <button type="button" class="btn btn-success pull-right" id="warranty_save" onclick="saveWarranty()">ذخیره</button>
                </div>
            </div>
        </div>
    </div>
    @include('panel.part.filelist', ['type' => 'checkbox', 'size' => [400,800]])
@stop
<!-- ./wrapper -->
@section('js')
<script>
  	var sortProductAddress = "{{asset('panel/products/sort')}}";
    var image_url = '{{asset(Storage::url(''))}}';
    var get_image = '{{asset('panel/products/images')}}';
    var Id = 0;

    function open_model(id){
        Id = id;
        document.getElementById('product').value = id;
        getImageOnModal(id);

        $('#modal-files').modal('show');
    }

    function getImageOnModal(id){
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
    }

    function updatePrice(url){
        var formData = new FormData();
        formData.append('price', moneyRaw(document.getElementById('price').value));
        formData.append('discount', document.getElementById('discount').value);
        formData.append('expire_at', document.getElementById('expire').value);
        formData.append('product', document.getElementById('product_id').value);

        $.ajax({
            type: 'POST',
            url: url,
            data: formData,
            success: function (data) {
                if(data.code == 100){
                    $.notify(
                        data.msg,
                        data.class
                    );
                    document.getElementById('price_form').reset();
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

    var warrantyUrl = '{{asset('panel/products/warranty')}}';

    function open_warranty(id) {
        document.getElementById('warranty_product_id').value = id;
        document.getElementById('warranty_text').value = '';
        $('#modal-warranty').modal('show');
        $.get(warrantyUrl + '/' + id, function (data) {
            if(data.code == 100){
                document.getElementById('warranty_text').value = data.warranty || '';
            }
            else{
                alert(data.msg);
            }
        });
    }

    function saveWarranty() {
        var id = document.getElementById('warranty_product_id').value;
        $('#warranty_save').prop('disabled', true);
        $.ajax({
            type: 'POST',
            url: warrantyUrl + '/' + id,
            data: {warranty: document.getElementById('warranty_text').value},
            success: function (data) {
                if(data.code == 100){
                    $.notify(data.msg, data.class);
                    $('#modal-warranty').modal('hide');
                }
                else{
                    alert(data.msg);
                }
            },
            error: function () {
                alert('خطایی رخ داد');
            },
            complete: function () {
                $('#warranty_save').prop('disabled', false);
            }
        });
    }

    function change_price(id) {
        document.getElementById('product_id').value = id;
        $("#modal-price").modal('show');
    }

    function removeProductImage(address){
        var formData = new FormData();
        $.ajax({
            type: 'GET',
            url: address,
            data: formData,
            success: function (data) {
                getImageOnModal(Id);
            },
            cache: false,
            contentType: false,
            processData: false
        });
    }

  function saveSortData(){
   var sorts = document.getElementsByClassName('data-sort');
    var sortData = [];
    for(var i=0; i < sorts.length; i++){
      sortData.push({'id': sorts[i].id , 'value' : sorts[i].value});

    }

    var formData = new FormData();
        formData.append('data', JSON.stringify(sortData));

    $.ajax({
            type: 'POST',
            url: sortProductAddress,
            data: formData,
            success: function (data) {

            },
            cache: false,
            contentType: false,
            processData: false
        })
  }
</script>
@stop
