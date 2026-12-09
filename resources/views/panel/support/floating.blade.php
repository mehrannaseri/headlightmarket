@extends('panel.part.master')

@section('css')
    <style>
        .fc-icon { display: inline-grid; place-items: center; width: 38px; height: 38px; border-radius: 50%; overflow: hidden; color: #fff; vertical-align: middle; }
        .fc-icon svg { width: 20px; height: 20px; }
        .fc-icon img { width: 100%; height: 100%; object-fit: cover; }
        .fc-link { display: inline-block; max-width: 260px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; vertical-align: middle; }
    </style>
@stop

@section('content')
    <section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">دکمه های تماس شناور</h3>
                    <button type="button" onclick="open_contact()" class="btn btn-primary btn-sm pull-left"><i class="fa fa-plus"></i> دکمه جدید</button>
                </div>
                <div class="box-body table-responsive">
                    <p class="help-block">دکمه های فعال گوشه پایین صفحات سایت نمایش داده می شوند. اگر فقط یک دکمه فعال باشد مستقیم همان را نشان می دهد، و اگر چند دکمه فعال باشد زیر یک دکمه «ارتباط با ما» جمع می شوند و با لمس آن باز می شوند. ترتیب نمایش با عدد «ترتیب» (کوچک تر، بالاتر) مشخص می شود.</p>
                    <table class="table table-bordered table-hover">
                        <tr>
                            <th style="width: 10px">#</th>
                            <th style="width: 50px"></th>
                            <th>نوع</th>
                            <th>عنوان</th>
                            <th>شماره / آیدی / لینک</th>
                            <th>لینک نهایی</th>
                            <th>ترتیب</th>
                            <th>وضعیت</th>
                            <th></th>
                        </tr>
                        @forelse($contacts as $contact)
                            <tr>
                                <td>{{$contact->id}}</td>
                                <td>
                                    <span class="fc-icon" style="background: {{$contact->color}}">
                                        @if($contact->icon)
                                            <img src="{{ App\Libraries\Helper::image($contact->icon) }}" alt="">
                                        @else
                                            @include('part.contact-icon', ['type' => $contact->type])
                                        @endif
                                    </span>
                                </td>
                                <td>{{ App\Models\FloatingContact::TYPES[$contact->type]['label'] ?? $contact->type }}</td>
                                <td>{{$contact->label}}</td>
                                <td dir="ltr" class="text-right">{{$contact->value}}</td>
                                <td dir="ltr" class="text-right"><a href="{{$contact->url}}" target="_blank" rel="noopener" class="fc-link">{{$contact->url}}</a></td>
                                <td>{{$contact->position}}</td>
                                <td>
                                    @if($contact->status)
                                        <span class="label label-success">فعال</span>
                                    @else
                                        <span class="label label-default">غیرفعال</span>
                                    @endif
                                </td>
                                <td style="white-space: nowrap">
                                    <button type="button" onclick="open_contact({{json_encode($contact->only(['id', 'type', 'title', 'value', 'position', 'status']) + ['icon' => $contact->icon ? App\Libraries\Helper::image($contact->icon) : null])}})" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></button>
                                    <form action="{{asset('panel/support/floating/'.$contact->id.'/remove')}}" method="post" style="display: inline" onsubmit="return confirm('این دکمه حذف شود؟')">
                                        {{csrf_field()}}
                                        <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-remove"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center text-muted">هنوز دکمه ای ثبت نشده است؛ تا وقتی دکمه فعالی نباشد چیزی در سایت نمایش داده نمی شود</td></tr>
                        @endforelse
                    </table>
                </div>
            </div>
        </div>
    </div>
    </section>

    <div class="modal fade" id="contact_modal">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="contact_form" action="{{asset('panel/support/floating')}}" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="contact_modal_title">دکمه جدید</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="contact_type">نوع</label>
                            <select id="contact_type" name="type" class="form-control" onchange="contact_type_changed()">
                                @foreach(App\Models\FloatingContact::TYPES as $key => $type)
                                    <option value="{{$key}}" data-hint="{{$type['hint']}}">{{$type['label']}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="contact_value">شماره / آیدی / لینک</label>
                            <input type="text" id="contact_value" name="value" class="form-control" maxlength="255" dir="ltr" required>
                            <p class="help-block"><span id="contact_hint"></span>؛ لینک کامل (https://...) هم قابل قبول است.</p>
                        </div>
                        <div class="form-group">
                            <label for="contact_title">عنوان (اختیاری)</label>
                            <input type="text" id="contact_title" name="title" class="form-control" maxlength="60" placeholder="مثلا پشتیبانی فروش؛ خالی بماند نام شبکه نمایش داده می شود">
                        </div>
                        <div class="form-group">
                            <label for="contact_icon">آیکن اختصاصی (اختیاری)</label>
                            <div id="contact_icon_current" style="display: none; margin-bottom: 6px">
                                <img id="contact_icon_img" src="" width="38" height="38" style="border-radius: 50%; object-fit: cover">
                                <label style="font-weight: normal; margin-right: 8px"><input type="checkbox" name="remove_icon" value="1"> حذف آیکن</label>
                            </div>
                            <input type="file" id="contact_icon" name="icon" accept=".png,.jpg,.jpeg,.svg,.webp">
                            <p class="help-block">اگر خالی بماند آیکن پیش فرض همان شبکه نمایش داده می شود. تصویر مربع (مثلا ۱۲۸×۱۲۸) بهترین نتیجه را دارد.</p>
                        </div>
                        <div class="form-group">
                            <label for="contact_position">ترتیب</label>
                            <input type="number" id="contact_position" name="position" class="form-control" min="0" value="0">
                        </div>
                        <div class="checkbox">
                            <label><input type="checkbox" id="contact_status" name="status" value="1" checked> فعال</label>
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
        function contact_type_changed(){
            var select = document.getElementById('contact_type');
            var hint = select.options[select.selectedIndex].getAttribute('data-hint');
            document.getElementById('contact_hint').innerText = hint;
            document.getElementById('contact_value').placeholder = hint;
        }
        function open_contact(contact){
            var form = document.getElementById('contact_form');
            form.action = '{{asset('panel/support/floating')}}' + (contact ? '/' + contact.id : '');
            form.reset();
            document.getElementById('contact_modal_title').innerText = contact ? 'ویرایش دکمه' : 'دکمه جدید';
            document.getElementById('contact_type').value = contact ? contact.type : 'whatsapp';
            document.getElementById('contact_value').value = contact ? contact.value : '';
            document.getElementById('contact_title').value = contact && contact.title ? contact.title : '';
            document.getElementById('contact_position').value = contact ? contact.position : {{ (int) $contacts->max('position') + 1 }};
            document.getElementById('contact_status').checked = contact ? !! contact.status : true;
            document.getElementById('contact_icon_current').style.display = contact && contact.icon ? 'block' : 'none';
            document.getElementById('contact_icon_img').src = contact && contact.icon ? contact.icon : '';
            contact_type_changed();
            $('#contact_modal').modal('show');
        }
    </script>
@stop
