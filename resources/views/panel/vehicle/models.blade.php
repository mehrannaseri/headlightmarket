@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">مدل های {{$brand->name}}</h3>
                    <div class="pull-left">
                        <a href="{{asset('panel/vehicles')}}" class="btn btn-default btn-sm"><i class="fa fa-arrow-right"></i> برندها</a>
                        <button type="button" onclick="open_model()" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> مدل جدید</button>
                    </div>
                </div>
                <div class="box-body table-responsive">
                    <p class="help-block">مدل های «پرطرفدار» به صورت میانبر زیر جستجوی خودرو در صفحه اصلی نمایش داده می شوند. مدلی که به محصولی وصل است قابل حذف نیست؛ غیرفعالش کنید.</p>
                    <table class="table table-bordered table-hover">
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>مدل</th>
                            <th>محصولات سازگار</th>
                            <th>ترتیب</th>
                            <th>پرطرفدار</th>
                            <th>وضعیت</th>
                            <th></th>
                        </tr>
                        @forelse($models as $model)
                            <tr>
                                <td>{{$model->id}}</td>
                                <td>{{$model->name}}</td>
                                <td>{{$model->products_count}}</td>
                                <td>{{$model->position}}</td>
                                <td>{!! $model->is_popular ? '<i class="fa fa-star text-yellow"></i>' : '' !!}</td>
                                <td>
                                    @if($model->status)
                                        <span class="label label-success">فعال</span>
                                    @else
                                        <span class="label label-default">غیرفعال</span>
                                    @endif
                                </td>
                                <td style="white-space: nowrap">
                                    <button type="button" onclick="open_model({{json_encode($model->only(['id', 'name', 'position', 'is_popular', 'status']))}})" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></button>
                                    <form action="{{asset('panel/vehicles/models/'.$model->id.'/remove')}}" method="post" style="display: inline" onsubmit="return confirm('این مدل حذف شود؟')">
                                        {{csrf_field()}}
                                        <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-remove"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted">هنوز مدلی برای این برند ثبت نشده است</td></tr>
                        @endforelse
                    </table>
                </div>
            </div>
        </div>
    </div>
    </section>

    <div class="modal fade" id="model_modal">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="model_form" action="{{asset('panel/vehicles/brands/'.$brand->id.'/models')}}" method="post">
                    {{csrf_field()}}
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="model_modal_title">مدل جدید</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group" id="model_name_group">
                            <label for="model_name">نام مدل</label>
                            <input type="text" id="model_name" name="name" class="form-control" maxlength="80" placeholder="مثلا پژو 206">
                        </div>
                        <div class="form-group" id="model_names_group">
                            <label for="model_names">نام مدل ها</label>
                            <textarea id="model_names" name="names" class="form-control" rows="6" placeholder="هر مدل در یک خط، مثلا:&#10;پژو 206&#10;پژو 207&#10;پژو 405"></textarea>
                            <p class="help-block">مدل هایی که از قبل وجود دارند نادیده گرفته می شوند.</p>
                        </div>
                        <div class="form-group">
                            <label for="model_position">ترتیب</label>
                            <input type="number" id="model_position" name="position" class="form-control" min="0" value="0">
                        </div>
                        <div class="checkbox">
                            <label><input type="checkbox" id="model_popular" name="is_popular" value="1"> پرطرفدار (نمایش در میانبرهای صفحه اصلی)</label>
                        </div>
                        <div class="checkbox">
                            <label><input type="checkbox" id="model_status" name="status" value="1" checked> فعال</label>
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
        function open_model(model){
            var form = document.getElementById('model_form');
            form.action = model ? '{{asset('panel/vehicles/models')}}/' + model.id : '{{asset('panel/vehicles/brands/'.$brand->id.'/models')}}';
            document.getElementById('model_modal_title').innerText = model ? 'ویرایش مدل' : 'مدل جدید';
            document.getElementById('model_name').value = model ? model.name : '';
            document.getElementById('model_names').value = '';
            // a new model form takes several names at once, one per line
            document.getElementById('model_name_group').style.display = model ? '' : 'none';
            document.getElementById('model_names_group').style.display = model ? 'none' : '';
            document.getElementById('model_name').required = !! model;
            document.getElementById('model_names').required = ! model;
            document.getElementById('model_position').value = model ? model.position : 0;
            document.getElementById('model_popular').checked = model ? !! model.is_popular : false;
            document.getElementById('model_status').checked = model ? !! model.status : true;
            $('#model_modal').modal('show');
        }
    </script>
@stop
