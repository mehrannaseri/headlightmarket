@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="box-body table-responsive">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>نوع</th>
                            <th>عکس</th>
                            <th>موقعیت</th>
                            <th>نمایش اسلاید</th>
                            <th></th>
                        </tr>
                        @foreach($banners as $item)
                            <tr>
                                <td>{{$item->id}}</td>
                                <td>{{$item->type}}</td>
                                <td><img src="{{\App\Libraries\Helper::image($item->file->url)}}" width="30" height="30"></td>
                                <td>{{$item->position}}
                                </td>
                                <td>
                                    @if($item->type === 'slide')
                                        <form method="post" action="{{asset('panel/banners/visibility/'.$item->id)}}">
                                            {{csrf_field()}}
                                            <select name="show_on_mobile51" class="form-control" onchange="this.form.submit()" aria-label="نمایش اسلاید در سایت‌ها">
                                                <option value="1" {{$item->show_on_mobile51 ? 'selected' : ''}}>موبوپلاس و موبایل ۵۱</option>
                                                <option value="0" {{!$item->show_on_mobile51 ? 'selected' : ''}}>فقط موبوپلاس</option>
                                            </select>
                                        </form>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{asset('panel/banners/remove/'.$item->id)}}" class="btn-sm btn-danger"><i class="fa fa-remove"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>
                <div class="box-footer clearfix">
                    {{$banners->links('pagination::bootstrap-4')}}
                </div>
            </div>
        </div>
    </div>
    </section>
@stop
<!-- ./wrapper -->
@section('js')

@stop
