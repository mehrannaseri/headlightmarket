@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <div class="row">
        <div class="col-md-12">
            <div class="box">
                <h3 class="box-title"> نقشه سایت</h3>
                @if($sitemapExists)
                    <div class="alert alert-success" role="alert">
                        فایل نقشه سایت در دسترس است.<br>
                        زمان آخرین آپدیت :  <span>{{$lastUpdate}}</span>
                    </div>
                @else
                    <div class="alert alert-warning" role="alert">
                        فایل نقشه سایت وجود ندارد.<br>
                    </div>
                @endif
                <form action="{{asset('panel/setting/sitemap')}}" role="form" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="box-body">
                    <!-- /.box-body -->

                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary">@if($sitemapExists) آپدیت نقشه سایت@else ساخت نقشه سایت @endif</button>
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
    $(function () {
        CKEDITOR.replace('editor1');
    })
</script>
@stop
