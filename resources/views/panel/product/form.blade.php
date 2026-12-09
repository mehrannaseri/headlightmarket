{{-- Product form shared by "add" and "edit". $cats, $carBrands; $product when editing --}}
@php
    $editing = isset($product);
    $isVariable = $editing && $product->isVariable();
    $basePrice = $editing ? $product->prices()->whereNull('variant_id')->first() : null;
    $activeDiscount = $editing ? $product->discount : null;
    $selectedCats = array_map('intval', old('category', $editing ? $product->categories->pluck('id')->all() : []));
    $priceValue = old('price', $basePrice ? ($basePrice->value ?? $basePrice->detail) : '');
    $discountUntil = old('discount_until', $activeDiscount ? \Morilog\Jalali\Jalalian::fromDateTime($activeDiscount->expire_at)->format('Y/m/d') : '');
@endphp
<style>
    .product-form .box-header .box-title { font-size: 15px; font-weight: 600; }
    .product-form .box-header .box-title i { margin-left: 6px; color: #3c8dbc; }
    .product-form__price-note { padding: 10px 12px; border-radius: 6px; background: #f4f8fb; }
    .product-form__offer-hint { margin-top: 6px; padding: 8px 10px; border-radius: 6px; background: #fff8e1; color: #8a6100; font-size: 12px; }
    .product-form__actions { position: sticky; bottom: 0; z-index: 5; display: flex; gap: 10px; align-items: center; padding: 12px 15px; border-top: 1px solid #e3e6ea; background: #fff; }
</style>
<div class="row product-form">
    <div class="col-md-8">
        <div class="box box-primary">
            <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-cube"></i>اطلاعات محصول</h3></div>
            <div class="box-body">
                <div class="form-group">
                    <label for="pf_title">عنوان</label>
                    <input type="text" name="title" id="pf_title" value="{{old('title', $editing ? $product->name : '')}}" class="form-control" placeholder="مثلا چراغ جلو پژو 206 طرح LED" required>
                </div>
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label for="pf_model">مدل / کد کالا</label>
                        <input type="text" name="model" id="pf_model" value="{{old('model', $editing ? $product->model : '')}}" class="form-control">
                    </div>
                    <div class="col-sm-6 form-group" id="pf_quantity_group">
                        <label for="pf_quantity">موجودی انبار</label>
                        @if($isVariable)
                            <input type="text" name="quantity" id="pf_quantity" value="{{$product->quantity}}" class="form-control" readonly>
                            <p class="help-block">مجموع موجودی ترکیب ها ({{$product->variant_attributes->pluck('name')->implode(' × ')}})</p>
                        @else
                            <input type="number" min="0" name="quantity" id="pf_quantity" value="{{old('quantity', $editing ? $product->quantity : '')}}" class="form-control" placeholder="صفر یعنی ناموجود">
                        @endif
                    </div>
                </div>
                <div class="form-group">
                    <label>دسته بندی (نوع قطعه)</label>
                    <select dir="rtl" name="category[]" multiple class="form-control select2" data-placeholder="مثلا چراغ جلو">
                        @foreach($cats as $cat)
                            <option value="{{$cat->id}}" {{in_array($cat->id, $selectedCats) ? 'selected' : ''}}>{{$cat->title}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="box box-primary">
            <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-car"></i>خودروهای سازگار</h3></div>
            <div class="box-body">
                @include('panel.product.fitment')
            </div>
        </div>

        <div class="box">
            <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-file-text"></i>توضیحات و ویژگی های کالا</h3></div>
            <div class="box-body">
                <textarea id="editor1" name="detail" cols="40">{{old('detail', $editing ? $product->detail : '')}}</textarea>
            </div>
        </div>

        <div class="box collapsed-box">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-search"></i>سئو (پیوند یکتا و متاتگ ها)</h3>
                <div class="box-tools pull-left"><button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i></button></div>
            </div>
            <div class="box-body">
                @php($flagHint = 'خالی بگذارید تا از روی عنوان ساخته شود.')
                @if($editing)
                    @include('panel.part.meta_tags', ['data' => $product, 'flag_hint' => $flagHint])
                @else
                    @include('panel.part.meta_tags', ['flag_hint' => $flagHint])
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="box box-warning">
            <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-money"></i>قیمت و تخفیف</h3></div>
            <div class="box-body">
                @if($isVariable)
                    <div class="product-form__price-note">
                        قیمت این محصول برای هر ترکیب ({{$product->variant_attributes->pluck('name')->implode(' × ')}}) جداگانه تعیین می شود.
                        <a href="{{asset('panel/products/attribute/'.$product->id)}}">ویرایش قیمت و موجودی ترکیب ها</a>
                    </div>
                @else
                    @unless($editing)
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" name="variable" value="1" id="pf_variable" {{old('variable') ? 'checked' : ''}}>
                                قیمت بر اساس ویژگی ها فرق می کند (مثلا رنگ و پایه)
                            </label>
                        </div>
                        <p class="help-block" id="pf_variable_note" style="display: none">بعد از ثبت، به صفحه ی «ویژگی ها، قیمت و موجودی» می روید و قیمت و موجودی هر ترکیب را وارد می کنید.</p>
                    @endunless
                    <div class="form-group" id="pf_price_group">
                        <label for="pf_price">قیمت (تومان)</label>
                        <input type="text" name="price" id="pf_price" value="{{$priceValue}}" class="form-control js-money" inputmode="numeric" autocomplete="off" placeholder="مثلا 1,850,000">
                        <p class="help-block">به جای عدد می توانید «تماس بگیرید» بنویسید.</p>
                    </div>
                @endif
                <div class="row">
                    <div class="col-xs-5 form-group">
                        <label for="pf_discount">تخفیف (٪)</label>
                        <input type="number" min="1" max="99" name="discount" id="pf_discount" value="{{old('discount', optional($activeDiscount)->value)}}" class="form-control" placeholder="مثلا 10">
                    </div>
                    <div class="col-xs-7 form-group">
                        <label for="pf_discount_until">پایان تخفیف (شمسی)</label>
                        <input type="text" name="discount_until" id="pf_discount_until" value="{{$discountUntil}}" class="form-control" dir="ltr" data-jdate data-jdate-min="today" autocomplete="off" placeholder="{{\Morilog\Jalali\Jalalian::now()->addDays(7)->format('Y/m/d')}}">
                    </div>
                </div>
                <div class="checkbox" style="margin-bottom: 0">
                    <label>
                        <input type="checkbox" name="special_offer" value="1" {{old('special_offer', $editing ? $product->special_offer : false) ? 'checked' : ''}}>
                        <strong>نمایش در «پیشنهاد ویژه» صفحه اصلی</strong>
                    </label>
                </div>
                <div class="product-form__offer-hint"><i class="fa fa-bolt"></i> محصولات دارای تخفیف فعال، بدون نیاز به این گزینه و تا پایان تخفیف، خودکار در «پیشنهاد ویژه» نمایش داده می شوند. برای حذف تخفیف، درصد را خالی کنید.</div>
            </div>
        </div>

        <div class="box">
            <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-shield"></i>گارانتی</h3></div>
            <div class="box-body">
                <textarea name="warranty" rows="3" class="form-control" placeholder="مثال: ۱۸ ماه گارانتی شرکتی">{{old('warranty', $editing ? $product->warranty : '')}}</textarea>
            </div>
        </div>

        <div class="box">
            <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-picture-o"></i>تصاویر محصول</h3></div>
            <div class="box-body">
                @include('panel.part.media-picker', ['name' => 'images', 'multiple' => true, 'preset' => [800, 800],
                    'selected' => $editing ? $product->files()->orderBy('id')->pluck('file_id')->all() : []])
            </div>
        </div>

        <div class="box">
            <div class="box-body">
                @if($editing)
                    <p class="text-muted" style="margin: 0">
                        وضعیت: {!! $product->trashed() ? '<span class="label label-default">غیرفعال</span>' : '<span class="label label-success">فعال</span>' !!}
                        — از لیست محصولات قابل تغییر است.
                    </p>
                @else
                    <div class="checkbox" style="margin: 0">
                        <label><input type="checkbox" name="publish" value="1" {{old('publish') ? 'checked' : ''}}> بلافاصله در سایت نمایش داده شود</label>
                    </div>
                    <p class="help-block" style="margin-bottom: 0">اگر تیک نزنید، محصول غیرفعال ثبت می شود و بعدا از لیست محصولات فعالش می کنید.</p>
                @endif
            </div>
        </div>
    </div>
</div>
<div class="product-form__actions">
    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {{$editing ? 'ذخیره تغییرات' : 'ثبت محصول'}}</button>
    <a href="{{asset('panel/products')}}" class="btn btn-default">انصراف</a>
</div>
