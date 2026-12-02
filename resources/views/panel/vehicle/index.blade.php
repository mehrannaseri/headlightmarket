@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">برندهای خودرو</h3>
                    <button type="button" onclick="open_brand()" class="btn btn-primary btn-sm pull-left"><i class="fa fa-plus"></i> برند جدید</button>
                </div>
                <div class="box-body table-responsive">
                    <p class="help-block">برندها و مدل های فعال در جستجوی «چراغ مخصوص خودروی خودت» صفحه اصلی نمایش داده می شوند. ترتیب نمایش با عدد «ترتیب» (کوچک تر، بالاتر) مشخص می شود.</p>
                    <table class="table table-bordered table-hover">
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>برند</th>
                            <th>نام انگلیسی</th>
                            <th>تعداد مدل</th>
                            <th>ترتیب</th>
                            <th>وضعیت</th>
                            <th></th>
                        </tr>
                        @forelse($brands as $brand)
                            <tr>
                                <td>{{$brand->id}}</td>
                                <td><a href="{{asset('panel/vehicles/brands/'.$brand->id.'/models')}}">{{$brand->name}}</a></td>
                                <td dir="ltr" class="text-right">{{$brand->name_en}}</td>
                                <td>{{$brand->models_count}}</td>
                                <td>{{$brand->position}}</td>
                                <td>
                                    @if($brand->status)
                                        <span class="label label-success">فعال</span>
                                    @else
                                        <span class="label label-default">غیرفعال</span>
                                    @endif
                                </td>
                                <td style="white-space: nowrap">
                                    <a href="{{asset('panel/vehicles/brands/'.$brand->id.'/models')}}" class="btn btn-default btn-xs"><i class="fa fa-car"></i> مدل ها</a>
                                    <button type="button" onclick="open_brand({{json_encode($brand->only(['id', 'name', 'name_en', 'position', 'status']))}})" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></button>
                                    <form action="{{asset('panel/vehicles/brands/'.$brand->id.'/remove')}}" method="post" style="display: inline" onsubmit="return confirm('این برند حذف شود؟')">
                                        {{csrf_field()}}
                                        <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-remove"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted">هنوز برندی ثبت نشده است</td></tr>
                        @endforelse
                    </table>
                </div>
            </div>
        </div>
    </div>
    </section>

    <div class="modal fade" id="brand_modal">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="brand_form" action="{{asset('panel/vehicles/brands')}}" method="post">
                    {{csrf_field()}}
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="brand_modal_title">برند جدید</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="brand_name">نام برند</label>
                            <input type="text" id="brand_name" name="name" class="form-control" maxlength="60" required placeholder="مثلا ایران‌خودرو">
                        </div>
                        <div class="form-group">
                            <label for="brand_name_en">نام انگلیسی (اختیاری)</label>
                            <input type="text" id="brand_name_en" name="name_en" class="form-control" maxlength="60" dir="ltr" placeholder="Iran Khodro">
                        </div>
                        <div class="form-group">
                            <label for="brand_position">ترتیب</label>
                            <input type="number" id="brand_position" name="position" class="form-control" min="0" value="0">
                        </div>
                        <div class="checkbox">
                            <label><input type="checkbox" id="brand_status" name="status" value="1" checked> فعال</label>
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
@stop

@section('js')
    <script>
        function open_brand(brand){
            var form = document.getElementById('brand_form');
            form.action = '{{asset('panel/vehicles/brands')}}' + (brand ? '/' + brand.id : '');
            document.getElementById('brand_modal_title').innerText = brand ? 'ویرایش برند' : 'برند جدید';
            document.getElementById('brand_name').value = brand ? brand.name : '';
            document.getElementById('brand_name_en').value = brand && brand.name_en ? brand.name_en : '';
            document.getElementById('brand_position').value = brand ? brand.position : 0;
            document.getElementById('brand_status').checked = brand ? !! brand.status : true;
            $('#brand_modal').modal('show');
        }
    </script>
@stop
