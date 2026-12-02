@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <div class="row">
        <div class="col-md-12">
            <div class="box">
                <form action="{{asset('panel/redirects/update/'.$url->id)}}" role="form" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="form-group">
                        <label>کد وضعیت</label>
                        <select  onchange="canAddNewAddress(this.value)" name="code" class="form-control">
                            <option value="" {{$url->status_code == NULL ? 'selected' : ''}}> تمام وضعیت ها</option>
                            <option value="301" {{$url->status_code == 301 ? 'selected' : ''}}>301 </option>
                            <option value="302" {{$url->status_code == 302 ? 'selected' : ''}}> 302</option>
                            <option value="303" {{$url->status_code == 303 ? 'selected' : ''}}> 303</option>
                            <option value="404" {{$url->status_code == 404 ? 'selected' : ''}}> 404</option>
                            <option value="410" {{$url->status_code == 410 ? 'selected' : ''}}> 410</option>

                        </select>
                    </div>
                    <div class="box-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1">آدرس قبلی</label>
                            <input type="text" name="old" value="{{$url->old}}" class="form-control" id="exampleInputEmail1" placeholder="">
                        </div>
                    </div>
                    <div id="new_address" style="display: {{in_array($url->status_code, [404, 410]) ? 'none' : ''}}" class="box-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1">آدرس جدید</label>
                            <input type="text" name="new" value="{{$url->new}}" class="form-control" id="exampleInputEmail1" placeholder="">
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
    <script>
        function canAddNewAddress(value){
            if(value == 410 || value == 404){
                document.getElementById('new_address').style.display = "none";
            }
            else{
                document.getElementById('new_address').style.display = "";
            }
        }
    </script>
@stop
