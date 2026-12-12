@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">آدرس و راه های تماس فروشگاه</h3>
                </div>
                <form action="{{asset('panel/support/contact/save')}}" role="form" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}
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
                            <p class="help-block">چند شماره را با کاما (,) از هم جدا کنید.</p>
                        </div>
                        <div class="form-group">
                            <label for="sender_phone">شماره تماس فرستنده</label>
                            <input type="text" name="sender_phone" id="sender_phone" value="{{@$contact->sender_phone}}" class="form-control" maxlength="30" dir="ltr" style="text-align: right">
                            <p class="help-block">روی برچسب مرسوله (چاپ آدرس سفارش ها) کنار آدرس بالا چاپ می شود. خالی بماند اولین شماره تماس بالا استفاده می شود.</p>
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
