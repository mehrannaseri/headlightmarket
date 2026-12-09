@extends('panel.part.master')

@section('css')
    <style>
        .tb-preview { display: inline-flex; align-items: center; justify-content: center; width: 58px; height: 64px; padding: 4px; border: 1px solid #e3e5e9; border-radius: 8px; background: #fff; vertical-align: middle; }
        .tb-preview img { max-width: 100%; max-height: 100%; }
        .tb-link { display: inline-block; max-width: 260px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; vertical-align: middle; }
        #badge_code { font-family: monospace; font-size: 12px; }
    </style>
@stop

@section('content')
    <section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">نمادهای اعتماد و مجوزها</h3>
                    <button type="button" onclick="open_badge()" class="btn btn-primary btn-sm pull-left"><i class="fa fa-plus"></i> نماد جدید</button>
                </div>
                <div class="box-body table-responsive">
                    <p class="help-block">نمادهای فعال در فوتر همه صفحات، بخش «نمادهای اعتماد» نمایش داده می شوند. برای نمادهایی که کد آماده می دهند (مثل اینماد، ساماندهی یا زرین پال) نوع «کد HTML» را انتخاب کنید و کد را عینا کپی کنید؛ برای بقیه تصویر و لینک تاییدیه کافی است. ترتیب نمایش با عدد «ترتیب» (کوچک تر، جلوتر) مشخص می شود.</p>
                    <table class="table table-bordered table-hover">
                        <tr>
                            <th style="width: 10px">#</th>
                            <th style="width: 70px"></th>
                            <th>عنوان</th>
                            <th>نوع</th>
                            <th>لینک</th>
                            <th>ترتیب</th>
                            <th>وضعیت</th>
                            <th></th>
                        </tr>
                        @forelse($badges as $badge)
                            <tr>
                                <td>{{$badge->id}}</td>
                                <td>
                                    @if($badge->type == 'image' && $badge->image_url)
                                        <span class="tb-preview"><img src="{{$badge->image_url}}" alt="" referrerpolicy="origin" loading="lazy"></span>
                                    @else
                                        <span class="tb-preview text-muted"><i class="fa fa-code fa-lg"></i></span>
                                    @endif
                                </td>
                                <td>{{$badge->title}}</td>
                                <td>{{ App\Models\TrustBadge::TYPES[$badge->type] ?? $badge->type }}</td>
                                <td dir="ltr" class="text-right">
                                    @if($badge->type == 'image' && $badge->link)
                                        <a href="{{$badge->link}}" target="_blank" rel="noopener" referrerpolicy="origin" class="tb-link">{{$badge->link}}</a>
                                        @if($badge->popup)<span class="label label-info">پنجره کوچک</span>@endif
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>{{$badge->position}}</td>
                                <td>
                                    @if($badge->status)
                                        <span class="label label-success">فعال</span>
                                    @else
                                        <span class="label label-default">غیرفعال</span>
                                    @endif
                                </td>
                                <td style="white-space: nowrap">
                                    <button type="button" onclick="open_badge({{json_encode($badge->only(['id', 'title', 'type', 'image', 'link', 'popup', 'code', 'position', 'status']) + ['image_url' => $badge->image_url])}})" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></button>
                                    <form action="{{asset('panel/trust-badges/'.$badge->id.'/remove')}}" method="post" style="display: inline" onsubmit="return confirm('این نماد حذف شود؟')">
                                        {{csrf_field()}}
                                        <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-remove"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted">هنوز نمادی ثبت نشده است؛ تا وقتی نماد فعالی نباشد بخش نمادهای اعتماد در فوتر نمایش داده نمی شود</td></tr>
                        @endforelse
                    </table>
                </div>
            </div>
        </div>
    </div>
    </section>

    <div class="modal fade" id="badge_modal">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="badge_form" action="{{asset('panel/trust-badges')}}" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="badge_modal_title">نماد جدید</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="badge_title">عنوان</label>
                            <input type="text" id="badge_title" name="title" class="form-control" maxlength="80" required placeholder="مثلا نماد اعتماد الکترونیکی">
                        </div>
                        <div class="form-group">
                            <label>نوع</label>
                            <div>
                                @foreach(App\Models\TrustBadge::TYPES as $key => $label)
                                    <label class="radio-inline"><input type="radio" name="type" value="{{$key}}" onchange="badge_type_changed()"> {{$label}}</label>
                                @endforeach
                            </div>
                        </div>

                        <div class="badge-fields" data-type="image">
                            <div class="form-group">
                                <label>تصویر نماد</label>
                                <div id="badge_image_current" style="display: none; margin-bottom: 6px">
                                    <span class="tb-preview"><img id="badge_image_img" src="" alt="" referrerpolicy="origin"></span>
                                    <small class="text-muted">تصویر فعلی؛ برای تغییر، تصویر جدید آپلود کنید یا آدرسش را وارد کنید</small>
                                </div>
                                <input type="file" name="image" accept=".png,.jpg,.jpeg,.gif,.svg,.webp">
                                <input type="url" id="badge_image_url" name="image_url" class="form-control" maxlength="500" dir="ltr" placeholder="یا آدرس تصویر: https://..." style="margin-top: 8px">
                            </div>
                            <div class="form-group">
                                <label for="badge_link">لینک تاییدیه (اختیاری)</label>
                                <input type="url" id="badge_link" name="link" class="form-control" maxlength="500" dir="ltr" placeholder="https://...">
                            </div>
                            <div class="checkbox">
                                <label><input type="checkbox" id="badge_popup" name="popup" value="1"> لینک در پنجره کوچک (پاپ آپ) باز شود</label>
                                <p class="help-block">ساماندهی و درگاه های پرداخت معمولا تاییدیه را در پنجره کوچک نشان می دهند؛ در غیر این صورت در تب جدید باز می شود.</p>
                            </div>
                        </div>

                        <div class="badge-fields" data-type="code">
                            <div class="form-group">
                                <label for="badge_code">کد HTML نماد</label>
                                <textarea id="badge_code" name="code" class="form-control" rows="6" dir="ltr" maxlength="5000" placeholder="<a referrerpolicy='origin' target='_blank' href='https://trustseal.enamad.ir/?id=...'>...</a>"></textarea>
                                <p class="help-block">کدی که سایت صادرکننده (اینماد، ساماندهی، زرین پال و ...) به شما داده را بدون تغییر اینجا بچسبانید.</p>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="badge_position">ترتیب</label>
                            <input type="number" id="badge_position" name="position" class="form-control" min="0" value="0">
                        </div>
                        <div class="checkbox">
                            <label><input type="checkbox" id="badge_status" name="status" value="1" checked> فعال</label>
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
        function badge_type_changed(){
            var type = document.querySelector('#badge_form [name=type]:checked').value;
            document.querySelectorAll('#badge_form .badge-fields').forEach(function(box){
                box.style.display = box.getAttribute('data-type') === type ? '' : 'none';
            });
            document.getElementById('badge_code').required = type === 'code';
        }
        function open_badge(badge){
            var form = document.getElementById('badge_form');
            var external = badge && badge.image && /^https?:\/\//i.test(badge.image);
            form.action = '{{asset('panel/trust-badges')}}' + (badge ? '/' + badge.id : '');
            form.reset();
            document.getElementById('badge_modal_title').innerText = badge ? 'ویرایش نماد' : 'نماد جدید';
            document.getElementById('badge_title').value = badge ? badge.title : '';
            form.querySelector('[name=type][value=' + (badge ? badge.type : 'image') + ']').checked = true;
            document.getElementById('badge_image_current').style.display = badge && badge.image_url ? 'block' : 'none';
            document.getElementById('badge_image_img').src = badge && badge.image_url ? badge.image_url : '';
            document.getElementById('badge_image_url').value = external ? badge.image : '';
            document.getElementById('badge_link').value = badge && badge.link ? badge.link : '';
            document.getElementById('badge_popup').checked = badge ? !! badge.popup : false;
            document.getElementById('badge_code').value = badge && badge.code ? badge.code : '';
            document.getElementById('badge_position').value = badge ? badge.position : {{ (int) $badges->max('position') + 1 }};
            document.getElementById('badge_status').checked = badge ? !! badge.status : true;
            badge_type_changed();
            $('#badge_modal').modal('show');
        }
    </script>
@stop
