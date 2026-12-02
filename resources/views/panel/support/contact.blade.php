@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header">
                    <div class="form-group">
                        <label for="contact_site">آدرس برای سایت</label>
                        <select id="contact_site" class="form-control" onchange="location.href='{{asset('panel/support/contact')}}?site='+this.value">
                            @foreach(\App\Models\Contact::SITES as $key => $title)
                                <option value="{{$key}}" {{$site === $key ? 'selected' : ''}}>{{$title}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <form action="{{asset('panel/support/contact/save')}}" role="form" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <input type="hidden" name="site" value="{{$site}}">
                    <div class="box-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1">آدرس</label>
                            <input type="text" name="address" value="{{@$contact->address}}" class="form-control" id="exampleInputEmail1" placeholder="">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">ایمیل</label>
                            <input type="text" name="email" value="{{@$contact->email}}" class="form-control" id="exampleInputEmail1" placeholder="">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">شماره های تماس</label>
                            <input type="text" name="tel" value="{{isset($contact->tel) ? @implode(',', json_decode(@$contact->tel)) : ''}}" class="form-control" id="exampleInputEmail1" placeholder="">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">پاسخگویی</label>
                            <input type="text" name="up_time" value="{{@$contact->up_time}}" class="form-control" id="exampleInputEmail1" placeholder="">
                        </div>
                    </div>
                    <!-- /.box-body -->

                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary">ارسال</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </section>

@stop
<!-- ./wrapper -->
@section('js')

@stop
