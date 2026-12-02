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
                    <div class="box-body">
                        <div class="form-group">
                            <label>۱) ویژگی را انتخاب کنید</label>
                            <div class="row">
                                <div class="col-sm-9">
                                    <select onchange="get_values(this.value)" id="attribute" name="attribute" class="form-control select2">
                                        <option value="" disabled selected hidden>انتخاب ویژگی (مثلا رنگ)</option>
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
                                                    <input name="value[]" value="{{$val->id}}" data-attr="{{$attribute->id}}" data-label="{{$val->value}}" onchange="build_variants()" type="checkbox" {{(in_array($val->id, old('value', $values)) ? 'checked' : '')}}>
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
                                <p class="help-block">اگر قیمت یا موجودی بر اساس یک یا چند ویژگی فرق می کند (مثلا رنگ و پایه)، آن ویژگی ها را تیک بزنید. برای هر ترکیب از مقدارهای تیک خورده یک ردیف ساخته می شود.</p>
                                <div id="variant_attributes">
                                    @foreach($attributes as $attribute)
                                        <label class="checkbox-inline variant-attr" data-attr="{{$attribute->id}}" style="display: none">
                                            <input type="checkbox" name="variant_attributes[]" value="{{$attribute->id}}" data-name="{{$attribute->name}}" onchange="build_variants()" {{in_array($attribute->id, old('variant_attributes', $variantAttributes)) ? 'checked' : ''}}>
                                            {{$attribute->name}}
                                        </label>
                                    @endforeach
                                </div>
                                <p class="help-block" id="variant_empty">ابتدا مقدارهای ویژگی را تیک بزنید.</p>
                                <div id="variant_table" class="table-responsive" style="display: none; margin-top: 10px">
                                    <table class="table table-bordered">
                                        <thead>
                                        <tr>
                                            <th style="width: 60px">فعال</th>
                                            <th>ترکیب</th>
                                            <th>قیمت (تومان)</th>
                                            <th>موجودی</th>
                                        </tr>
                                        </thead>
                                        <tbody id="variant_rows"></tbody>
                                    </table>
                                    <p class="help-block">ترکیب هایی که وجود ندارند را غیرفعال کنید. موجودی کل محصول به صورت خودکار مجموع موجودی ترکیب ها می شود و تخفیف محصول روی همه ی آن ها اعمال می شود.</p>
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
                            <label>نمایش در صفحه محصول (وقتی قیمت بر اساس این ویژگی است)</label>
                            <select name="display" class="form-control">
                                @foreach(\App\Models\Attribute::DISPLAYS as $key => $label)
                                    <option value="{{$key}}">{{$label}}</option>
                                @endforeach
                            </select>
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
                            <label>
                                <input type="checkbox" id="has_color" onchange="document.getElementById('color_value').disabled = ! this.checked">
                                رنگ (برای ویژگی هایی که به صورت دایره رنگی نمایش داده می شوند)
                            </label>
                            <input type="color" id="color_value" value="#ffffff" disabled>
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
            if(! attribute){
                // open the product's first price-affecting attribute, or any attribute it has values of
                attribute = $('#variant_attributes input:checked').first().val() ||
                    $('#attribute_form input[name="value[]"]:checked').first().data('attr');
                if(attribute)
                    $('#attribute').val(attribute).trigger('change');
            }
            if(attribute){
                get_values(attribute)
            }
            build_variants();
        });
        // saved (or just submitted) combinations: {"3-17": {active, price, quantity}}
        var savedVariants = {!! json_encode((object) old('variants', $variants->all())) !!};

        function build_variants(){
            var form = document.getElementById('attribute_form');
            var tbody = document.getElementById('variant_rows');

            // keep what was typed in rows that are rebuilt
            var typed = {};
            $(tbody).find('tr').each(function(){
                typed[this.dataset.key] = {
                    active: $(this).find('.variant-active').is(':checked'),
                    price: $(this).find('.variant-price').val(),
                    quantity: $(this).find('.variant-quantity').val()
                };
            });

            var axes = [];
            $('.variant-attr').each(function(){
                var attr = this.dataset.attr;
                var values = $(form).find('input[name="value[]"][data-attr="'+attr+'"]:checked').map(function(){
                    return {id: parseInt(this.value, 10), label: this.dataset.label};
                }).get();
                // only attributes with ticked values can be chosen
                this.style.display = values.length ? '' : 'none';
                var checkbox = $(this).find('input')[0];
                if(values.length && checkbox.checked){
                    axes.push({name: checkbox.dataset.name, values: values});
                }
            });
            document.getElementById('variant_empty').style.display = $('.variant-attr:visible').length ? 'none' : '';

            var combos = [[]];
            axes.forEach(function(axis){
                var next = [];
                combos.forEach(function(combo){
                    axis.values.forEach(function(value){ next.push(combo.concat([value])); });
                });
                combos = next;
            });

            var hasSaved = Object.keys(savedVariants).length > 0;
            tbody.innerHTML = '';
            if(axes.length){
                combos.forEach(function(combo){
                    var key = combo.map(function(v){ return v.id; }).sort(function(a, b){ return a - b; }).join('-');
                    var row = typed[key] || savedVariants[key] || {active: ! hasSaved, price: '', quantity: 0};
                    var tr = document.createElement('tr');
                    tr.dataset.key = key;
                    tr.innerHTML =
                        '<td><input type="checkbox" class="variant-active" value="1"></td>' +
                        '<td class="variant-label"></td>' +
                        '<td><input type="text" inputmode="numeric" autocomplete="off" class="form-control js-money variant-price" placeholder="مثلا 1000000"></td>' +
                        '<td><input type="number" min="0" class="form-control variant-quantity"></td>';
                    var name = 'variants[' + key + ']';
                    $(tr).find('.variant-active').attr('name', name + '[active]').prop('checked', !! row.active && row.active !== '0');
                    $(tr).find('.variant-label').text(combo.map(function(v, i){ return axes[i].name + ': ' + v.label; }).join('، '));
                    $(tr).find('.variant-price').attr('name', name + '[price]').val(row.price ? moneyFormat(row.price) : '');
                    $(tr).find('.variant-quantity').attr('name', name + '[quantity]').val(row.quantity == null ? 0 : row.quantity);
                    tbody.appendChild(tr);
                });
            }
            document.getElementById('variant_table').style.display = axes.length ? '' : 'none';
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
            if($('#has_color').is(':checked'))
                formData.append('color', $('#color_value').val());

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
        }
</script>
@stop
