@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <div class="row">
        <div class="col-md-12">
            <div class="box">
                <form action="{{asset('panel/redirects/save')}}" role="form" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="form-group">
                        <label>کد وضعیت</label>
                        <select onchange="canAddNewAddress(this.value)" name="code" class="form-control">
                            <option value=""> تمام وضعیت ها</option>
                            <option value="301">301 </option>
                            <option value="302"> 302</option>
                            <option value="303"> 303</option>
                            <option value="404"> 404</option>
                            <option value="410"> 410</option>

                        </select>
                    </div>
                    <div class="box-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1">آدرس قبلی</label>
                            <input type="text" name="old" value="{{old('old')}}" class="form-control" id="exampleInputEmail1" placeholder="">
                        </div>
                    </div>
                    <div id="new_address" class="box-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1">آدرس جدید</label>
                            <input type="text" name="new" value="{{old('new')}}" class="form-control" id="exampleInputEmail1" placeholder="">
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
