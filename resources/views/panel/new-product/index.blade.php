@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
    <div class="row">
        <div class="col-md-12">
            <button type="button" onclick="newProduct()" class="btn btn-success"> افزودن محصول جدید</button>

            <div class="box">
                <div class="box-body table-responsive">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>نام محصول</th>
                            <th>قیمت</th>
                            <th>وضعیت</th>
                            <th></th>
                        </tr>
                        <tbody id="list">
                            @include('panel.part.new-product', ['products' => $products])
                        </tbody>

                    </table>
                </div>
                <div class="box-footer clearfix">
                    {{$products->links('pagination::bootstrap-4')}}
                </div>
            </div>
        </div>
    </div>
    </section>
    <div class="modal  fade" id="change-modal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">تغییر قیمت و موجودی محصول</h4>
                </div>
                <div class="modal-body">
                    <form method="post" id="price_form" role="form" method="post" enctype="multipart/form-data">
                        {{csrf_field()}}
                        <input type="hidden" name="product" value="" id="product_id" >
                        <div class="box-body">
                            <div class="form-group">
                                <label for="price">قیمت جدید</label>
                                <input type="text" id="newPrice" name="price" class="js-money" inputmode="numeric" autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label for="available">موجود</label>
                                <input type="checkbox" id="available" checked name="available" value="">
                            </div>
                        </div>

                        <div class="form-group">
                            <button id="save-price" onclick="updatePrice()" type="button" class="btn btn-success pull-right">ذخیره</button>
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
    <div class="modal  fade" id="new-modal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">محصول جدید</h4>
                </div>
                <div class="modal-body">
                    <form method="post" id="product_form" role="form" method="post" enctype="multipart/form-data">
                        {{csrf_field()}}
                        <div class="box-body">
                            <div class="form-group">
                                <label for="name">نام محصول </label>
                                <input type="text" id="name" name="name">
                            </div>
                            <div class="form-group">
                                <label for="price">قیمت </label>
                                <input type="text" id="price" name="price" class="js-money" inputmode="numeric" autocomplete="off">
                            </div>
                        </div>

                        <div class="form-group">
                            <button id="save-product" onclick="saveNewProduct()" type="button" class="btn btn-success pull-right">ذخیره</button>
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
    var Id = 0;
    var url = '{{asset('panel/new-products/')}}';
    function open_model(id){
        Id = id;

        $('#change-modal').modal('show');
    }

    function newProduct(){
        $('#new-modal').modal('show');
    }

    function saveNewProduct(){
        document.getElementById('save-product').disabled = true;
        var formData = new FormData();
        formData.append('price', moneyRaw(document.getElementById('price').value));
        formData.append('name', document.getElementById('name').value);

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
                    document.getElementById('product_form').reset();
                    document.getElementById('list').innerHTML = data.data;
                }
                else{
                    alert(data.msg);
                }
                document.getElementById('save-product').disabled = false;
                $('#new-modal').modal('hide');
            },
            error: function(error){
                $.notify(
                    "خطایی رخ داد",
                    "danger"
                );
                document.getElementById('save-product').disabled = false;
                $('#new-modal').modal('hide');
            },
            cache: false,
            contentType: false,
            processData: false
        })
    }

    function updatePrice(){
        document.getElementById('save-price').disabled = true;
        var formData = new FormData();
        formData.append('price', moneyRaw(document.getElementById('newPrice').value));
        formData.append('available', document.getElementById('available').checked);

        $.ajax({
            type: 'POST',
            url: url+'/'+Id,
            data: formData,
            success: function (data) {
                if(data.code == 100){
                    $.notify(
                        data.msg,
                        data.class
                    );
                    document.getElementById('price_form').reset();
                    document.getElementById('list').innerHTML = data.data;
                }
                else{
                    alert(data.msg);
                }
                document.getElementById('save-price').disabled = false;
                $('#change-modal').modal('hide');
            },
            error: function(error){
                $.notify(
                    "خطایی رخ داد",
                    "danger"
                );
                document.getElementById('save-price').disabled = false;
                $('#change-modal').modal('hide');
            },
            cache: false,
            contentType: false,
            processData: false
        })
    }

</script>
@stop
