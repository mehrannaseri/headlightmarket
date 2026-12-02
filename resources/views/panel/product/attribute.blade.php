@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <div class="row">

        <div class="col-md-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">ویژگی های محصول : {{$product->name}}</h3>
                </div>
                <form action="{{asset('panel/products/attribute')}}" role="form" method="post" enctype="multipart/form-data" id="attribute_form">
                    {{csrf_field()}}
                    <input type="hidden" name="product" value="{{$product->id}}">
                    <input type="hidden" name="variable_attribute" id="variable_attribute" value="{{old('variable_attribute', $product->variable_attribute)}}">
                    <div class="box-body">
                        <div class="form-group">
                            <label>۱) ویژگی را انتخاب کنید</label>
                            <div class="row">
                                <div class="col-sm-9">
                                    <select onchange="get_values(this.value)" id="attribute" name="attribute" class="form-control select2">
                                        <option disabled selected hidden>انتخاب ویژگی (مثلا رنگ)</option>
                                        @foreach($attributes as $attr)
                                            <option value="{{$attr->id}}">{{$attr->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-3">
                                    <button type="button" data-target="#add" data-toggle="modal" class="btn btn-default btn-block">ویژگی جدید</button>
                                </div>
                            </div>
                        </div>
                        <div id="value_area" style="display: none">
                            <div class="form-group">
                                <label>۲) مقدارهای این ویژگی که برای محصول وجود دارد را تیک بزنید</label>
                                <div class="clearfix">
                                    @foreach($attributes as $attribute)
                                        @foreach($attribute->values as $val)
                                            <div class="values col-sm-2 area_{{$attribute->id}}">
                                                <label>
                                                    <input name="value[]" value="{{$val->id}}" data-attr="{{$attribute->id}}" onchange="toggle_variant_rows()" type="checkbox" {{(in_array($val->id, old('value', $values)) ? 'checked' : '')}}>
                                                    {{$val->value}}
                                                </label>
                                            </div>
                                        @endforeach
                                    @endforeach
                                </div>
                                <button type="button" data-target="#add_value" data-toggle="modal" class="btn btn-default btn-sm">افزودن مقدار جدید</button>
                            </div>

                            <div class="form-group">
                                <label>۳) قیمت و موجودی</label>
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" id="variable_toggle" onchange="toggle_variable(this.checked)">
                                        قیمت هر مقدار این ویژگی فرق می کند (مثلا رنگ سفید ۱،۰۰۰ تومان و رنگ مشکی ۲،۰۰۰ تومان)
                                    </label>
                                </div>
                                <p class="help-block" id="variable_notice" style="display: none"></p>
                                <div id="variant_table" class="table-responsive" style="display: none">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th>مقدار</th>
                                            <th>قیمت (تومان)</th>
                                            <th>موجودی</th>
                                        </tr>
                                        @foreach($attributes as $attribute)
                                            @foreach($attribute->values as $val)
                                                <tr class="variant-row variant_{{$attribute->id}}" data-value="{{$val->id}}" style="display: none">
                                                    <td>{{$val->value}}</td>
                                                    <td><input type="text" inputmode="numeric" autocomplete="off" class="form-control js-money" name="variants[{{$val->id}}][price]" value="{{old("variants.$val->id.price", optional($variants->get($val->id))->value)}}" placeholder="مثلا 1000000"></td>
                                                    <td><input type="number" min="0" class="form-control" name="variants[{{$val->id}}][quantity]" value="{{old("variants.$val->id.quantity", optional($variants->get($val->id))->quantity ?? 0)}}"></td>
                                                </tr>
                                            @endforeach
                                        @endforeach
                                    </table>
                                    <p class="help-block">موجودی کل محصول به صورت خودکار مجموع موجودی مقدارها می شود و تخفیف محصول روی همه ی آن ها اعمال می شود.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.box-body -->

                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary">ذخیره</button>
                    </div>
                </form>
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
    <div class="modal  fade" id="add_value">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">افزودن مقدار جدید به ویژگی</h4>
                </div>
                <div class="modal-body">
                    <form id="value_form" action="{{asset('panel/values/save/')}}" method="post">
                        {{csrf_field()}}
                        <div class="form-group">
                            <label for="exampleInputFile">عنوان مقدار</label>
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
        $(document).ready(function(){
            $('.select2').select2({
                dir: 'rtl'
            });
            var attribute = document.getElementById('attribute').value;
            if(! attribute && variableAttr){
                $('#attribute').val(variableAttr).trigger('change');
                attribute = variableAttr;
            }
            if(attribute){
                get_values(attribute)
            }
        });
        var variableAttr = document.getElementById('variable_attribute').value;
        var attributeNames = {!! json_encode($attributes->pluck('name', 'id')) !!};

        function toggle_variable(on){
            var attr = String(attrId);
            if(on){
                variableAttr = attr;
            }
            else if(variableAttr === attr){
                variableAttr = '';
            }
            document.getElementById('variable_attribute').value = variableAttr;
            toggle_variant_rows();
        }

        function toggle_variant_rows(){
            var attr = String(attrId);
            var on = variableAttr === attr;
            document.getElementById('variable_toggle').checked = on;
            document.getElementById('variant_table').style.display = on ? '' : 'none';
            $('.variant-row').hide();
            if(on){
                $('#attribute_form input[name="value[]"][data-attr="'+attr+'"]:checked').each(function(){
                    $('.variant-row[data-value="'+this.value+'"]').show();
                });
            }
            var notice = document.getElementById('variable_notice');
            if(variableAttr && variableAttr !== attr){
                notice.innerText = 'هم اکنون قیمت محصول بر اساس «' + attributeNames[variableAttr] + '» تعیین می شود. فعال کردن این گزینه آن را جایگزین می کند.';
                notice.style.display = '';
            }
            else{
                notice.style.display = 'none';
            }
        }
        var attrId;
        function open_modal(modal) {

            $(modal).modal('show');
        }

        function edit(modal, item, url){
            item = JSON.parse(item);
            $('#title').val(item.name);
            document.getElementById('edit_form').action = url;
            open_modal(modal);
        }

        function saveData(){
            var formData = new FormData();
            formData.append('title', $("#title_value").val());

            $.ajax({
                type: 'POST',
                url:  document.getElementById('value_form').action+'/'+attrId,
                data: formData,
                success: function (result) {
                    if (result.class === 'success'){
                        window.location.reload();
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

        function get_values(id) {
            attrId = id;
            document.getElementById('value_area').style.display = '';
            var items = document.getElementsByClassName('values');
            for(var i =0; i < items.length; i++){
                items[i].style.display = '';
                if(! $(items[i]).hasClass("area_"+id)){
                    items[i].style.display = 'none';
                }
            }
            toggle_variant_rows();

        }
</script>
@stop
