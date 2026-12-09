@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">مشخصات فنی: {{$product->name}}</h3>
                </div>
                <div class="box-body table-responsive">
                    @if($product->specifications->isEmpty())
                        <p class="text-muted">هنوز مشخصه ای ثبت نشده است. با دکمه «افزودن مشخصه» اضافه کنید؛ در صفحه محصول زیر بخش «مشخصات» نمایش داده می شود.</p>
                    @else
                        <table class="table table-bordered">
                            <tr>
                                <th style="width: 10px">#</th>
                                <th>گروه</th>
                                <th>عنوان</th>
                                <th>مقدار</th>
                                <th style="width: 60px"></th>
                            </tr>
                            @foreach($product->specifications->sortBy('title_id') as $item)
                                <tr>
                                    <td>{{$item->id}}</td>
                                    <td>{{optional($item->title)->title}}</td>
                                    <td>{{$item->key}}</td>
                                    <td>{{$item->value}}</td>
                                    <td>
                                        <a href="{{asset('panel/specification/remove/'.$item->id)}}" onclick="return confirm('این مشخصه حذف شود؟')" class="btn btn-sm btn-danger" title="حذف"><i class="fa fa-trash"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                    @endif
                </div>
                <div class="box-footer">
                    <button type="button" data-target="#add_new" data-toggle="modal" class="btn btn-primary"><i class="fa fa-plus"></i> افزودن مشخصه</button>
                    <a href="{{asset('panel/products')}}" class="btn btn-default">بازگشت به محصولات</a>
                </div>
            </div>
        </div>
    </div>
    </section>
    <div class="modal  fade" id="add_new">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">افزودن</h4>
                </div>
                <div class="modal-body">
                    <form action="{{asset('panel/specification/save')}}" method="post">
                        {{csrf_field()}}
                        <input type="hidden" value="{{$product->id}}" name="product" />
                        <div class="form-group">
                            <label for="spec_title">گروه</label>
                            <select name="title" id="spec_title" class="form-control">
                                <option value="">{{\App\Models\Title::DEFAULT}} (پیش فرض)</option>
                                @foreach($titles->where('title', '!=', \App\Models\Title::DEFAULT) as $title)
                                    <option value="{{$title->id}}" {{old('title') == $title->id ? 'selected' : ''}}>{{$title->title}}</option>
                                @endforeach
                            </select>
                            <p class="help-block">گروه های بیشتر را از <a href="{{asset('panel/title')}}">عنوان های مشخصات</a> بسازید.</p>
                        </div>
                        <div class="form-group">
                            <label for="spec_key">عنوان مشخصه</label>
                            <input type="text" value="{{old('key')}}" id="spec_key" name="key" class="form-control" maxlength="191" placeholder="مثلا: نوع لامپ" required>
                        </div>
                        <div class="form-group">
                            <label for="spec_value">مقدار</label>
                            <input type="text" value="{{old('value')}}" id="spec_value" name="value" class="form-control" maxlength="191" placeholder="مثلا: LED" required>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-success">ذخیره</button>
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
@if($errors->any())
<script>
    $(function () { $('#add_new').modal('show'); });
</script>
@endif
@stop
