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
                            <th>آدرس قبلی</th>
                            <th>آدرس جدید</th>
                            <th>کد وضعیت</th>
                            <th></th>
                        </tr>
                        @foreach($urls as $item)
                            <tr>
                                <td>{{$item->id}}</td>
                                <td><a href="{{$item->old}}" target="_blank"> {{$item->old}}</a></td>
                                <td><a href="{{$item->new}}" target="_blank"> {{$item->new}}</a></td>
                                <td>{{$item->status_code}}
                                </td>
                                <td nowrap>
                                    <a href="{{asset('panel/redirects/edit/'.$item->id)}}" class="btn-sm btn-success"><i class="fa fa-edit"></i></a>
                                    <a href="{{asset('panel/redirects/remove/'.$item->id)}}" class="btn-sm btn-danger"><i class="fa fa-remove"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>
                <div class="box-footer clearfix">
                    {{$urls->links('pagination::bootstrap-4')}}
                </div>
            </div>
        </div>
    </div>
    </section>
@stop
<!-- ./wrapper -->
@section('js')

@stop
