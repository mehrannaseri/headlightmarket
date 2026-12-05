@extends('panel.part.master')

@section('css')
<style>
    .attr-toolbar { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-bottom: 14px; }
    .attr-toolbar input { max-width: 260px; }
    .attr-grid { display: flex; flex-wrap: wrap; }
    .attr-col { margin-bottom: 14px; }
    .attr-card { height: 100%; border: 1px solid #e3e6ea; border-radius: 6px; background: #fff; transition: border-color .2s, box-shadow .2s; }
    .attr-card.has-values { border-color: #9cc3e6; }
    .attr-card.is-variant { border-color: #f39c12; box-shadow: 0 0 0 2px rgba(243, 156, 18, .18); }
    .attr-card__head { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 10px; padding: 9px 12px; border-bottom: 1px solid #f0f0f0; background: #fafbfc; border-radius: 6px 6px 0 0; }
    .attr-card__head strong { font-size: 14px; }
    .attr-card__head small { color: #999; }
    .attr-card__variant { margin: 0 auto 0 0; font-weight: normal; font-size: 12px; cursor: pointer; }
    .attr-card.is-variant .attr-card__variant { color: #c87f0a; font-weight: 600; }
    .attr-card__values { display: flex; flex-wrap: wrap; gap: 6px; padding: 10px 12px; }
    .attr-value { display: inline-flex; align-items: center; gap: 5px; margin: 0; padding: 3px 9px; border: 1px solid #e3e6ea; border-radius: 14px; font-weight: normal; cursor: pointer; user-select: none; }
    .attr-value:has(input:checked) { border-color: #3c8dbc; background: #eaf3fa; }
    .attr-value input { margin: 0; }
    .swatch { display: inline-block; width: 14px; height: 14px; border-radius: 50%; border: 1px solid rgba(0, 0, 0, .2); vertical-align: middle; }
    .variant-bulk { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin-bottom: 12px; padding: 10px; border-radius: 6px; background: #f7f9fb; }
    .variant-bulk .form-control { width: auto; min-width: 130px; }
    .variant-table td, .variant-table th { vertical-align: middle !important; }
    .variant-table tr.is-off td { background: #fafafa; color: #aaa; }
    .variant-table tr.is-off input[type=text], .variant-table tr.is-off input[type=number] { opacity: .5; }
    .variant-table tr.group-start td { border-top: 2px solid #d2d6de; }
    .variant-table .form-control { min-width: 110px; }
    .attr-savebar { position: sticky; bottom: 0; z-index: 5; display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 15px; border-top: 1px solid #e3e6ea; background: #fff; }
</style>
@stop

@section('content')
<?php
// price-affecting attributes first (in their saved order), then attributes the product has values of, then the rest
$checkedValues = old('value', $values);
$variantOrder = array_flip(old('variant_attributes', $variantAttributes));
$attributes = $attributes->sortBy(function($attribute) use ($checkedValues, $variantOrder){
    $hasValues = $attribute->values->pluck('id')->intersect($checkedValues)->isNotEmpty();
    return [isset($variantOrder[$attribute->id]) ? 0 : ($hasValues ? 1 : 2), $variantOrder[$attribute->id] ?? 0, $attribute->id];
})->values();
?>
    <section class="content">
        <form action="{{asset('panel/products/attribute')}}" role="form" method="post" id="attribute_form">
            {{csrf_field()}}
            <input type="hidden" name="product" value="{{$product->id}}">

            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">ویژگی ها، قیمت و موجودی: {{$product->name}}</h3>
                    <div class="pull-left">
                        <a href="{{asset('panel/products/edit/'.$product->id)}}" class="btn btn-default btn-sm"><i class="fa fa-edit"></i> ویرایش محصول</a>
                        <a href="{{asset('panel/products')}}" class="btn btn-default btn-sm"><i class="fa fa-list"></i> لیست محصولات</a>
                    </div>
                </div>
                <div class="box-body">
                    <p class="help-block">
                        ۱) مقدارهایی از هر ویژگی که این محصول دارد را تیک بزنید (برای نمایش در مشخصات و فیلترها).
                        ۲) اگر قیمت یا موجودی بر اساس یک یا چند ویژگی فرق می کند (مثلا رنگ و پایه)، در کارت آن ویژگی «قیمت بر اساس این ویژگی» را روشن کنید.
                    </p>
                    <div class="attr-toolbar">
                        <input type="search" id="attr_search" class="form-control input-sm" placeholder="جستجوی ویژگی…">
                        <button type="button" data-target="#add" data-toggle="modal" class="btn btn-default btn-sm"><i class="fa fa-plus"></i> ویژگی جدید</button>
                        <a href="{{asset('panel/attributes')}}" class="btn btn-link btn-sm" target="_blank">مدیریت ویژگی ها و رنگ مقدارها</a>
                    </div>
                    <div class="row attr-grid">
                        @foreach($attributes as $attribute)
                            <div class="col-sm-6 col-lg-4 attr-col" data-name="{{$attribute->name}}">
                                <div class="attr-card" data-attr="{{$attribute->id}}">
                                    <div class="attr-card__head">
                                        <strong>{{$attribute->name}}</strong>
                                        <small>{{\App\Models\Attribute::DISPLAYS[$attribute->display] ?? ''}}</small>
                                        <label class="attr-card__variant" title="برای هر مقدار این ویژگی قیمت و موجودی جدا تعیین می شود">
                                            <input type="checkbox" name="variant_attributes[]" value="{{$attribute->id}}" data-name="{{$attribute->name}}" onchange="build_variants()" {{isset($variantOrder[$attribute->id]) ? 'checked' : ''}}>
                                            قیمت بر اساس این ویژگی
                                        </label>
                                    </div>
                                    <div class="attr-card__values">
                                        @foreach($attribute->values as $val)
                                            <label class="attr-value">
                                                <input name="value[]" value="{{$val->id}}" data-attr="{{$attribute->id}}" data-label="{{$val->value}}" data-color="{{$val->color}}" onchange="build_variants()" type="checkbox" {{in_array($val->id, $checkedValues) ? 'checked' : ''}}>
                                                @if($val->color)<span class="swatch" style="background: {{$val->color}}"></span>@endif
                                                {{$val->value}}
                                            </label>
                                        @endforeach
                                        <button type="button" class="btn btn-link btn-xs add-value-btn" data-attr="{{$attribute->id}}" data-name="{{$attribute->name}}"><i class="fa fa-plus"></i> مقدار جدید</button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">ترکیب ها، قیمت و موجودی</h3>
                </div>
                <div class="box-body">
                    <p class="help-block" id="variant_empty">
                        این محصول قیمت ساده دارد و قیمتش از دکمه «قیمت و تخفیف» در لیست محصولات تنظیم می شود.
                        برای قیمت گذاری بر اساس ویژگی (مثلا رنگ و پایه)، در کارت آن ویژگی ها «قیمت بر اساس این ویژگی» را روشن کنید و مقدارهایشان را تیک بزنید.
                    </p>
                    <div id="variant_table" style="display: none">
                        <div class="variant-bulk">
                            <strong>تکمیل سریع:</strong>
                            <select id="bulk_scope" class="form-control input-sm"></select>
                            <input type="text" id="bulk_price" class="form-control input-sm js-money" inputmode="numeric" autocomplete="off" placeholder="قیمت (تومان)">
                            <input type="number" id="bulk_quantity" class="form-control input-sm" min="0" placeholder="موجودی">
                            <button type="button" class="btn btn-info btn-sm" onclick="bulk_apply()">اعمال روی ترکیب های فعال</button>
                            <span class="text-muted">|</span>
                            <button type="button" class="btn btn-link btn-sm" onclick="bulk_active(true)">فعال کردن همه</button>
                            <button type="button" class="btn btn-link btn-sm" onclick="bulk_active(false)">غیرفعال کردن همه</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-condensed variant-table">
                                <thead><tr id="variant_head"></tr></thead>
                                <tbody id="variant_rows"></tbody>
                            </table>
                        </div>
                        <p class="help-block">
                            ترکیب هایی که وجود ندارند را غیرفعال کنید. موجودی کل محصول به صورت خودکار مجموع موجودی ترکیب های فعال می شود و تخفیف محصول روی همه ی آن ها اعمال می شود.
                        </p>
                    </div>
                </div>
                <div class="attr-savebar">
                    <span class="text-muted" id="variant_summary"></span>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> ذخیره</button>
                </div>
            </div>
        </form>
    </section>

    <div class="modal fade" id="add">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{asset('panel/attributes/save')}}" method="post">
                    {{csrf_field()}}
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title">ویژگی جدید</h4>
                    </div>
                    <div class="modal-body">
                        <p class="text-warning small">صفحه بعد از ذخیره دوباره بارگذاری می شود؛ اگر تغییری داده اید ابتدا آن را ذخیره کنید.</p>
                        <div class="form-group">
                            <label for="title">عنوان ویژگی</label>
                            <input type="text" id="title" name="title" class="form-control" placeholder="مثلا پایه">
                        </div>
                        <div class="form-group">
                            <label>نمایش در صفحه محصول (وقتی قیمت بر اساس این ویژگی است)</label>
                            <select name="display" class="form-control">
                                @foreach(\App\Models\Attribute::DISPLAYS as $key => $label)
                                    <option value="{{$key}}">{{$label}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success pull-right">ذخیره</button>
                        <button type="button" class="btn btn-default pull-left" data-dismiss="modal">خروج</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="add_value">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">مقدار جدید برای «<span id="add_value_attr"></span>»</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="title_value">عنوان مقدار</label>
                        <input type="text" id="title_value" class="form-control" placeholder="مثلا H7 یا زرد">
                    </div>
                    <div class="form-group">
                        <label>
                            <input type="checkbox" id="has_color" onchange="document.getElementById('color_value').disabled = ! this.checked">
                            رنگ (برای ویژگی هایی که به صورت دایره رنگی نمایش داده می شوند)
                        </label>
                        <input type="color" id="color_value" value="#ffffff" disabled>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="saveData()" class="btn btn-success pull-right">ذخیره و تیک زدن</button>
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">خروج</button>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script>
        // saved (or just submitted) combinations: {"3-17": {active, price, quantity}}
        var savedVariants = {!! json_encode((object) old('variants', $variants->all())) !!};
        var addValueUrl = '{{asset('panel/values/save')}}';
        var addValueAttr = null;

        $(document).ready(function(){
            build_variants();

            document.getElementById('attr_search').addEventListener('input', function(){
                var term = this.value.trim();
                $('.attr-col').each(function(){
                    this.style.display = ! term || this.dataset.name.indexOf(term) > -1 ? '' : 'none';
                });
            });

            $(document).on('click', '.add-value-btn', function(){
                addValueAttr = this.dataset.attr;
                document.getElementById('add_value_attr').textContent = this.dataset.name;
                $('#title_value').val('');
                $('#has_color').prop('checked', false);
                $('#color_value').prop('disabled', true);
                $('#add_value').modal('show');
            });

            $('#variant_rows').on('input change', 'input', function(){
                if($(this).hasClass('variant-active'))
                    $(this).closest('tr').toggleClass('is-off', ! this.checked);
                update_summary();
            });
        });

        function axes(){
            var form = document.getElementById('attribute_form');
            var list = [];
            $('.attr-card').each(function(){
                var card = this;
                var values = $(form).find('input[name="value[]"][data-attr="'+card.dataset.attr+'"]:checked').map(function(){
                    return {id: parseInt(this.value, 10), label: this.dataset.label, color: this.dataset.color};
                }).get();
                var variant = $(card).find('input[name="variant_attributes[]"]')[0];
                $(card).toggleClass('has-values', values.length > 0).toggleClass('is-variant', variant.checked);
                if(variant.checked && values.length){
                    list.push({name: variant.dataset.name, values: values});
                }
            });
            return list;
        }

        function build_variants(){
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

            var list = axes();
            var combos = [[]];
            list.forEach(function(axis){
                var next = [];
                combos.forEach(function(combo){
                    axis.values.forEach(function(value){ next.push(combo.concat([value])); });
                });
                combos = next;
            });

            var head = document.getElementById('variant_head');
            head.innerHTML = '';
            ['فعال'].concat(list.map(function(axis){ return axis.name; }), ['قیمت (تومان)', 'موجودی']).forEach(function(title, i){
                var th = document.createElement('th');
                th.textContent = title;
                if(i === 0) th.style.width = '50px';
                head.appendChild(th);
            });

            var hasSaved = Object.keys(savedVariants).length > 0;
            tbody.innerHTML = '';
            if(list.length){
                combos.forEach(function(combo, index){
                    var key = combo.map(function(v){ return v.id; }).sort(function(a, b){ return a - b; }).join('-');
                    var row = typed[key] || savedVariants[key] || {active: ! hasSaved, price: '', quantity: 0};
                    var active = !! row.active && row.active !== '0';
                    var name = 'variants[' + key + ']';
                    var tr = document.createElement('tr');
                    tr.dataset.key = key;
                    tr.dataset.values = combo.map(function(v){ return v.id; }).join(',');
                    tr.className = (active ? '' : 'is-off') + (index > 0 && combo[0].id !== combos[index - 1][0].id ? ' group-start' : '');

                    var td = document.createElement('td');
                    td.innerHTML = '<input type="checkbox" class="variant-active" value="1">';
                    $(td).find('input').attr('name', name + '[active]').prop('checked', active);
                    tr.appendChild(td);

                    combo.forEach(function(value){
                        var cell = document.createElement('td');
                        if(value.color){
                            var swatch = document.createElement('span');
                            swatch.className = 'swatch';
                            swatch.style.background = value.color;
                            swatch.style.marginLeft = '5px';
                            cell.appendChild(swatch);
                        }
                        cell.appendChild(document.createTextNode(value.label));
                        tr.appendChild(cell);
                    });

                    var price = document.createElement('td');
                    price.innerHTML = '<input type="text" inputmode="numeric" autocomplete="off" class="form-control input-sm js-money variant-price" placeholder="مثلا 1000000">';
                    $(price).find('input').attr('name', name + '[price]').val(row.price ? moneyFormat(row.price) : '');
                    tr.appendChild(price);

                    var quantity = document.createElement('td');
                    quantity.innerHTML = '<input type="number" min="0" class="form-control input-sm variant-quantity">';
                    $(quantity).find('input').attr('name', name + '[quantity]').val(row.quantity == null ? 0 : row.quantity);
                    tr.appendChild(quantity);

                    tbody.appendChild(tr);
                });
            }

            var scope = document.getElementById('bulk_scope');
            var current = scope.value;
            scope.innerHTML = '';
            scope.appendChild(new Option('همه ترکیب ها', ''));
            list.forEach(function(axis){
                axis.values.forEach(function(value){
                    scope.appendChild(new Option('فقط ' + axis.name + ': ' + value.label, value.id));
                });
            });
            scope.value = $(scope).find('option[value="' + current + '"]').length ? current : '';

            document.getElementById('variant_table').style.display = list.length ? '' : 'none';
            document.getElementById('variant_empty').style.display = list.length ? 'none' : '';
            update_summary();
        }

        function scoped_rows(){
            var scope = document.getElementById('bulk_scope').value;
            return $('#variant_rows tr').filter(function(){
                return ! scope || this.dataset.values.split(',').indexOf(scope) > -1;
            });
        }

        function bulk_apply(){
            var price = moneyRaw(document.getElementById('bulk_price').value);
            var quantity = document.getElementById('bulk_quantity').value;
            if(price === '' && quantity === ''){
                $.notify('قیمت یا موجودی را وارد کنید', 'warn', {position: 'right'});
                return;
            }
            scoped_rows().each(function(){
                if(! $(this).find('.variant-active').is(':checked')) return;
                if(price !== '') $(this).find('.variant-price').val(moneyFormat(price));
                if(quantity !== '') $(this).find('.variant-quantity').val(quantity);
            });
            update_summary();
        }

        function bulk_active(on){
            scoped_rows().each(function(){
                $(this).find('.variant-active').prop('checked', on);
                $(this).toggleClass('is-off', ! on);
            });
            update_summary();
        }

        function update_summary(){
            var rows = $('#variant_rows tr');
            var active = rows.filter(function(){ return $(this).find('.variant-active').is(':checked'); });
            var stock = 0, missing = 0;
            active.each(function(){
                stock += parseInt($(this).find('.variant-quantity').val(), 10) || 0;
                if(! moneyRaw($(this).find('.variant-price').val())) missing++;
            });
            var text = '';
            if(rows.length){
                text = active.length + ' ترکیب فعال از ' + rows.length + ' — موجودی کل ' + stock;
                if(missing) text += ' — ' + missing + ' ترکیب بدون قیمت';
            }
            document.getElementById('variant_summary').textContent = text;
        }

        function saveData(){
            var formData = new FormData();
            formData.append('title', $("#title_value").val());
            if($('#has_color').is(':checked'))
                formData.append('color', $('#color_value').val());

            $.ajax({
                type: 'POST',
                url: addValueUrl + '/' + addValueAttr,
                data: formData,
                success: function (result) {
                    if (result.class === 'success' && result.value){
                        // add the new value to its card, ticked, without reloading the page
                        var value = result.value;
                        var label = $('<label class="attr-value"></label>');
                        var input = $('<input type="checkbox" name="value[]" onchange="build_variants()" checked>')
                            .val(value.id).attr({'data-attr': addValueAttr, 'data-label': value.value, 'data-color': value.color || ''});
                        label.append(input);
                        if(value.color) label.append($('<span class="swatch"></span>').css('background', value.color));
                        label.append(document.createTextNode(' ' + value.value));
                        $('.attr-card[data-attr="' + addValueAttr + '"] .add-value-btn').before(label);
                        $('#add_value').modal('hide');
                        build_variants();
                    }
                    $.notify(result.msg, result.class, { position:"right" });
                },
                cache: false,
                contentType: false,
                processData: false
            })
        }
    </script>
@stop
