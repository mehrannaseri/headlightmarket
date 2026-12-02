@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">نوع قطعه</h3>
                    <button type="button" onclick="open_part_type()" class="btn btn-primary btn-sm pull-left"><i class="fa fa-plus"></i> نوع قطعه جدید</button>
                </div>
                <div class="box-body table-responsive">
                    <p class="help-block">نوع هر محصول (مثلا چراغ جلو یا کاسه چراغ) در صفحه ویرایش محصول انتخاب می شود. انواع فعال در جستجوی خودرو و میانبرهای صفحه اصلی نمایش داده می شوند.</p>
                    <table class="table table-bordered table-hover">
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>نوع قطعه</th>
                            <th>تعداد محصول</th>
                            <th>ترتیب</th>
                            <th>وضعیت</th>
                            <th></th>
                        </tr>
                        @forelse($partTypes as $partType)
                            <tr>
                                <td>{{$partType->id}}</td>
                                <td>{{$partType->name}}</td>
                                <td>{{$partType->products_count}}</td>
                                <td>{{$partType->position}}</td>
                                <td>
                                    @if($partType->status)
                                        <span class="label label-success">فعال</span>
                                    @else
                                        <span class="label label-default">غیرفعال</span>
                                    @endif
                                </td>
                                <td style="white-space: nowrap">
                                    <button type="button" onclick="open_part_type({{json_encode($partType->only(['id', 'name', 'position', 'status']))}})" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></button>
                                    <form action="{{asset('panel/part-types/'.$partType->id.'/remove')}}" method="post" style="display: inline" onsubmit="return confirm('این نوع قطعه حذف شود؟')">
                                        {{csrf_field()}}
                                        <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-remove"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">هنوز نوع قطعه ای ثبت نشده است</td></tr>
                        @endforelse
                    </table>
                </div>
            </div>
        </div>
    </div>
    </section>

    <div class="modal fade" id="part_type_modal">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="part_type_form" action="{{asset('panel/part-types')}}" method="post">
                    {{csrf_field()}}
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="part_type_modal_title">نوع قطعه جدید</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="part_type_name">نام</label>
                            <input type="text" id="part_type_name" name="name" class="form-control" maxlength="60" required placeholder="مثلا چراغ جلو">
                        </div>
                        <div class="form-group">
                            <label for="part_type_position">ترتیب</label>
                            <input type="number" id="part_type_position" name="position" class="form-control" min="0" value="0">
                        </div>
                        <div class="checkbox">
                            <label><input type="checkbox" id="part_type_status" name="status" value="1" checked> فعال</label>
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
        function open_part_type(partType){
            var form = document.getElementById('part_type_form');
            form.action = '{{asset('panel/part-types')}}' + (partType ? '/' + partType.id : '');
            document.getElementById('part_type_modal_title').innerText = partType ? 'ویرایش نوع قطعه' : 'نوع قطعه جدید';
            document.getElementById('part_type_name').value = partType ? partType.name : '';
            document.getElementById('part_type_position').value = partType ? partType.position : 0;
            document.getElementById('part_type_status').checked = partType ? !! partType.status : true;
            $('#part_type_modal').modal('show');
        }
    </script>
@stop
