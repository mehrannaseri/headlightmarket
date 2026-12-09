@extends('panel.part.master')

@section('css')
<style>
    .product-filters .form-group { margin-bottom: 10px; }
    .product-table td { vertical-align: middle !important; }
    .product-thumb { width: 48px; height: 48px; object-fit: contain; border-radius: 6px; background: #fff; border: 1px solid #eee; }
    .product-name { font-weight: 600; }
    .product-inactive { background: #fafafa; }
    .product-inactive .product-name, .product-inactive .product-thumb { opacity: .6; }
    .product-table > tbody > tr > td, .product-table > tbody > tr > th { padding: 8px 6px; }
    .product-table .product-col { min-width: 200px; }
    .product-table .cars-col { min-width: 140px; }
    .product-actions { width: 196px; min-width: 196px; }
    .offer-switch { display: inline-flex; align-items: center; gap: 6px; margin: 4px 0 0; font-weight: normal; font-size: 12px; cursor: pointer; user-select: none; }
    .offer-switch input { position: absolute; opacity: 0; pointer-events: none; }
    .offer-switch__track { position: relative; width: 34px; height: 18px; border-radius: 18px; background: #d2d6de; transition: background .2s; }
    .offer-switch__track:after { content: ""; position: absolute; top: 2px; right: 2px; width: 14px; height: 14px; border-radius: 50%; background: #fff; box-shadow: 0 1px 2px rgba(0, 0, 0, .3); transition: transform .2s; }
    .offer-switch input:checked + .offer-switch__track { background: #f39c12; }
    .offer-switch input:checked + .offer-switch__track:after { transform: translateX(-16px); }
    .offer-switch input:focus-visible + .offer-switch__track { box-shadow: 0 0 0 3px rgba(243, 156, 18, .35); }
    .offer-auto { margin-top: 3px; font-size: 11px; color: #c87f0a; }
    .product-actions .btn { margin-bottom: 3px; }
</style>
@stop

@section('content')
    <section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">محصولات <small>{{number_format($products->total())}} مورد</small></h3>
                    <a href="{{asset('panel/products/add')}}" class="btn btn-primary btn-sm pull-left"><i class="fa fa-plus"></i> محصول جدید</a>
                </div>
                <form method="get" action="{{asset('panel/products')}}" class="box-body product-filters">
                    <div class="row">
                        <div class="col-sm-4 col-md-3 form-group">
                            <input type="search" name="q" value="{{request('q')}}" class="form-control" placeholder="جستجوی نام یا مدل محصول">
                        </div>
                        <div class="col-sm-4 col-md-3 form-group">
                            <select name="cat" class="form-control">
                                <option value="">همه دسته بندی ها</option>
                                @foreach($cats as $cat)
                                    <option value="{{$cat->id}}" {{request('cat') == $cat->id ? 'selected' : ''}}>{{$cat->title}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-4 col-md-2 form-group">
                            <select name="brand" id="filter_brand" class="form-control">
                                <option value="">همه برندهای خودرو</option>
                                @foreach($carBrands as $brand)
                                    <option value="{{$brand->id}}" {{request('brand') == $brand->id ? 'selected' : ''}}>{{$brand->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-4 col-md-2 form-group">
                            <select name="model" id="filter_model" class="form-control" data-selected="{{request('model')}}">
                                <option value="">همه مدل ها</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4 col-md-2 form-group">
                            <select name="type" class="form-control">
                                <option value="">قیمت ساده و ترکیبی</option>
                                <option value="offer" {{request('type') == 'offer' ? 'selected' : ''}}>فقط پیشنهاد ویژه (انتخابی یا تخفیف دار)</option>
                                <option value="variable" {{request('type') == 'variable' ? 'selected' : ''}}>فقط دارای ترکیب (مثلا رنگ و پایه)</option>
                                <option value="simple" {{request('type') == 'simple' ? 'selected' : ''}}>فقط قیمت ساده</option>
                            </select>
                        </div>
                        <div class="col-sm-4 col-md-2 form-group">
                            <select name="fitment" class="form-control">
                                <option value="">خودروی سازگار: همه</option>
                                <option value="none" {{request('fitment') == 'none' ? 'selected' : ''}}>بدون خودروی سازگار</option>
                            </select>
                        </div>
                        <div class="col-sm-4 col-md-2 form-group">
                            <select name="status" class="form-control">
                                <option value="">فعال و غیرفعال</option>
                                <option value="active" {{request('status') == 'active' ? 'selected' : ''}}>فقط فعال</option>
                                <option value="inactive" {{request('status') == 'inactive' ? 'selected' : ''}}>فقط غیرفعال</option>
                            </select>
                        </div>
                        <div class="col-sm-12 col-md-6 form-group text-left">
                            <a href="{{asset('panel/products')}}" class="btn btn-default">حذف فیلترها</a>
                            <button type="submit" class="btn btn-info"><i class="fa fa-filter"></i> اعمال فیلتر</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="box">
                <div class="box-body table-responsive no-padding">
                    <table class="table table-hover product-table">
                        <tr>
                            <th style="width: 10px">#</th>
                            <th style="width: 56px"></th>
                            <th class="product-col">محصول</th>
                            <th>دسته بندی</th>
                            <th class="cars-col">خودروهای سازگار</th>
                            <th>قیمت (تومان)</th>
                            <th>موجودی</th>
                            <th>تخفیف / پیشنهاد ویژه</th>
                            <th>وضعیت</th>
                            <th></th>
                        </tr>
                        @forelse($products as $item)
                            <?php
                            $isVariable = $item->variant_attributes->isNotEmpty();
                            $range = $variantPrices->get($item->id);
                            $cars = $item->carModels;
                            ?>
                            <tr class="{{$item->trashed() ? 'product-inactive' : ''}}">
                                <td>{{$item->id}}</td>
                                <td><img src="{{\App\Libraries\Helper::image(@$item->file->data->url)}}" alt="" class="product-thumb"></td>
                                <td>
                                    <a href="{{\App\Libraries\Helper::link($item)}}" target="_blank" class="product-name">{{$item->name}}</a>
                                    <div class="text-muted small">{{$item->model}}</div>
                                </td>
                                <td>{!! $item->categories->isNotEmpty() ? e($item->categories->pluck('title')->implode('، ')) : '<span class="label label-warning">ثبت نشده</span>' !!}</td>
                                <td>
                                    @if($cars->isEmpty())
                                        <span class="label label-warning">ثبت نشده</span>
                                    @else
                                        <span title="{{$cars->map(function($car){ return optional($car->brand)->name.' '.$car->name; })->implode('، ')}}">
                                            {{$cars->take(3)->pluck('name')->implode('، ')}}
                                            @if($cars->count() > 3)
                                                <span class="badge">+{{$cars->count() - 3}}</span>
                                            @endif
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($isVariable)
                                        @if($range)
                                            {{$range->min_price == $range->max_price ? number_format($range->min_price) : number_format($range->min_price).' تا '.number_format($range->max_price)}}
                                        @endif
                                        <div>
                                            <a href="{{asset('panel/products/attribute/'.$item->id)}}" class="label label-primary" title="قیمت هر ترکیب در صفحه ویژگی ها تعیین می شود">
                                                {{$item->variants_count}} ترکیب: {{$item->variant_attributes->pluck('name')->implode(' × ')}}
                                            </a>
                                        </div>
                                    @else
                                        {{optional($item->price)->value != null ? number_format(optional($item->price)->value) : optional($item->price)->detail}}
                                    @endif
                                </td>
                                <td>
                                    <span class="{{$item->quantity == 0 ? 'text-red' : ($item->quantity < 3 ? 'text-yellow' : '')}}">{{number_format($item->quantity)}}</span>
                                </td>
                                <td>
                                    @if($item->discount)
                                        {{$item->discount->value}}٪
                                        <div class="text-muted small">تا {{\Morilog\Jalali\Jalalian::fromDateTime($item->discount->expire_at)->format('Y/m/d')}}</div>
                                    @endif
                                    <label class="offer-switch" title="نمایش در بخش «پیشنهاد ویژه» صفحه اصلی">
                                        <input type="checkbox" data-offer-toggle="{{$item->id}}" {{$item->special_offer ? 'checked' : ''}}>
                                        <span class="offer-switch__track"></span>
                                        <span>ویژه</span>
                                    </label>
                                    @if($item->discount)
                                        <div class="offer-auto" title="محصولات دارای تخفیف فعال خودکار در پیشنهاد ویژه نمایش داده می شوند"><i class="fa fa-bolt"></i> خودکار (تخفیف دار)</div>
                                    @endif
                                </td>
                                <td>
                                    @if($item->trashed())
                                        <span class="label label-default">غیرفعال</span>
                                    @else
                                        <span class="label label-success">فعال</span>
                                    @endif
                                </td>
                                <td class="product-actions">
                                    <a href="{{asset('panel/products/edit/'.$item->id)}}" class="btn btn-success btn-xs" title="ویرایش اطلاعات، دسته بندی و خودروهای سازگار"><i class="fa fa-edit"></i> ویرایش</a>
                                    <a href="{{asset('panel/products/attribute/'.$item->id)}}" class="btn btn-warning btn-xs" title="ویژگی ها و ترکیب های قیمت (مثلا رنگ و پایه)"><i class="fa fa-sliders"></i> ویژگی و قیمت</a>
                                    <a href="#" onclick="change_price(this); return false;" data-id="{{$item->id}}" data-variable="{{$isVariable ? 1 : 0}}"
                                       data-price="{{$isVariable ? '' : (optional($item->price)->value ?? optional($item->price)->detail)}}"
                                       data-discount="{{optional($item->discount)->value}}"
                                       data-expire="{{$item->discount ? \Morilog\Jalali\Jalalian::fromDateTime($item->discount->expire_at)->format('Y/m/d') : ''}}"
                                       class="btn btn-info btn-xs" title="{{$isVariable ? 'تخفیف' : 'قیمت و تخفیف'}}"><i class="fa fa-money"></i></a>
                                    <a href="#" onclick="open_model('{{$item->id}}'); return false;" class="btn btn-default btn-xs" title="تصاویر"><i class="fa fa-picture-o"></i></a>
                                    <a href="#" onclick="open_warranty('{{$item->id}}'); return false;" class="btn btn-primary btn-xs" title="گارانتی"><i class="fa fa-shield"></i></a>
                                    <a href="{{asset('panel/products/description/'.$item->id)}}" class="btn btn-default btn-xs" title="توضیحات"><i class="fa fa-file-text"></i></a>
                                    <a href="{{asset('panel/specification/'.$item->id)}}" class="btn btn-default btn-xs" title="مشخصات فنی"><i class="fa fa-table"></i></a>
                                    <a href="{{asset('panel/tags/product/'.$item->id)}}" class="btn btn-default btn-xs" title="تگ ها"><i class="fa fa-tags"></i></a>
                                    <a href="{{asset('panel/schema/Product/'.$item->id)}}" class="btn btn-default btn-xs" title="سوالات متداول"><i class="fa fa-question"></i></a>
                                    @if($item->trashed())
                                        <a href="{{asset('panel/products/active/'.$item->id)}}" class="btn btn-success btn-xs" title="فعال کردن"><i class="fa fa-check"></i></a>
                                    @else
                                        <a href="{{asset('panel/products/remove/'.$item->id)}}" class="btn btn-danger btn-xs" title="غیرفعال کردن"><i class="fa fa-ban"></i></a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="10" class="text-center text-muted" style="padding: 30px">محصولی با این فیلترها پیدا نشد</td></tr>
                        @endforelse
                    </table>
                </div>
                <div class="box-footer clearfix">
                    {{$products->links('pagination::bootstrap-4')}}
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
                            <label>افزودن عکس به محصول</label>
                            @include('panel.part.media-picker', ['name' => 'images', 'multiple' => true, 'preset' => [800, 800]])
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
                        <div class="form-group" id="price_group">
                            <label for="price">قیمت</label>
                            <input type="text" id="price" name="price" class="js-money form-control" inputmode="numeric" autocomplete="off">
                        </div>
                        <p class="alert alert-info" id="price_variable_note" style="display: none">
                            قیمت این محصول برای هر ترکیب (مثلا رنگ و پایه) جداگانه تعیین می شود؛ برای تغییر قیمت به صفحه
                            <a href="#" id="price_variable_link">ویژگی و قیمت</a>
                            بروید. تخفیف زیر روی همه ترکیب ها اعمال می شود.
                        </p>
                        <div class="row">
                            <div class="form-group col-sm-6">
                                <label for="discount">درصد تخفیف</label>
                                <input type="text" id="discount" name="discount" class="form-control" inputmode="numeric" autocomplete="off" placeholder="مثلا 10">
                                <p class="help-block">برای حذف تخفیف ۰ بزنید.</p>
                            </div>
                            <div class="form-group col-sm-6">
                                <label for="expire">پایان تخفیف (شمسی)</label>
                                <input type="text" id="expire" name="expire_at" class="form-control" dir="ltr" data-jdate data-jdate-min="today" autocomplete="off" placeholder="{{\Morilog\Jalali\Jalalian::now()->addDays(7)->format('Y/m/d')}}">
                                <p class="help-block">تا پایان همین روز فعال است.</p>
                            </div>
                        </div>
                        <p class="text-danger" id="price_error" style="display: none"></p>
                        <div class="form-group clearfix">
                            <button onclick="updatePrice('{{asset('panel/products/price')}}')" type="button" class="btn btn-success pull-right" id="price_save">ذخیره</button>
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
@stop
<!-- ./wrapper -->
@section('js')
<script>
    var image_url = '{{asset(Storage::url(''))}}';
    var get_image = '{{asset('panel/products/images')}}';
    var Id = 0;

    function open_model(id){
        Id = id;
        document.getElementById('product').value = id;
        if(window.MediaPicker) MediaPicker.reset(document.getElementById('images'));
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
        var error = document.getElementById('price_error');
        error.style.display = 'none';
        $('#price_save').prop('disabled', true);

        $.ajax({
            type: 'POST',
            url: url,
            data: formData,
            success: function (data) {
                if(data.code == 100){
                    // the row shows the price and discount; the message comes back with the page
                    location.reload();
                    return;
                }
                error.textContent = data.msg;
                error.style.display = '';
                $('#price_save').prop('disabled', false);
            },
            error: function (xhr) {
                error.textContent = (xhr.responseJSON && xhr.responseJSON.msg) || 'ذخیره نشد؛ دوباره تلاش کنید';
                error.style.display = '';
                $('#price_save').prop('disabled', false);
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

    // "special offer" switch: hand-picked products join the home page's special offers band
    document.querySelectorAll('[data-offer-toggle]').forEach(function (box) {
        box.addEventListener('change', function () {
            box.disabled = true;
            $.post('{{asset('panel/products')}}/' + box.dataset.offerToggle + '/offer', {status: box.checked ? 1 : 0})
                .done(function (data) { $.notify(data.msg, data.class, {position: 'right'}); })
                .fail(function () { box.checked = ! box.checked; $.notify('ذخیره نشد', 'error', {position: 'right'}); })
                .always(function () { box.disabled = false; });
        });
    });

    function change_price(button) {
        var id = button.dataset.id, isVariable = button.dataset.variable === '1';
        document.getElementById('product_id').value = id;
        document.getElementById('price').value = button.dataset.price ? moneyFormat(button.dataset.price) : '';
        document.getElementById('discount').value = button.dataset.discount || '';
        document.getElementById('expire').value = button.dataset.expire || '';
        document.getElementById('price_error').style.display = 'none';
        $('#price_save').prop('disabled', false);
        document.getElementById('price_group').style.display = isVariable ? 'none' : '';
        document.getElementById('price_variable_note').style.display = isVariable ? '' : 'none';
        document.getElementById('price_variable_link').href = '{{asset('panel/products/attribute')}}/' + id;
        $("#modal-price").modal('show');
    }

    // brand filter fills the model filter
    (function () {
        var brands = {!! json_encode($carBrands->mapWithKeys(function($brand){ return [$brand->id => $brand->models->map->only(['id', 'name'])->values()]; })) !!};
        var brand = document.getElementById('filter_brand');
        var model = document.getElementById('filter_model');
        function fill() {
            var models = brands[brand.value] || [];
            model.innerHTML = '';
            model.appendChild(new Option(brand.value ? 'همه مدل های این برند' : 'ابتدا برند را انتخاب کنید', ''));
            models.forEach(function (item) {
                model.appendChild(new Option(item.name, item.id, false, String(item.id) === model.dataset.selected));
            });
            model.disabled = ! brand.value;
        }
        brand.addEventListener('change', function () { model.dataset.selected = ''; fill(); });
        fill();
    })();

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

</script>
@stop
