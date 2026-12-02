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
                            <th>نام</th>
                            <th>شماره تلفن</th>
                            <th>وضعیت</th>
                            <th></th>
                        </tr>
                        @foreach($supporters as $item)
                            <tr>
                                <td>{{$item->id}}</td>
                                <td>{{$item->name}}</td>
                                <td>{{$item->mobile}}</td>
                                <td>
                                    @if($item->active)
                                        <label class="label label-success">Active</label>
                                    @else
                                        <label class="label label-warning">InActive</label>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{asset('panel/support/edit/'.$item->id)}}" class="btn-sm btn-info"><i class="fa fa-edit"></i></a>
                                    @if($item->active)
                                        <a href="{{asset('panel/support/inactive/'.$item->id)}}" class="btn-sm btn-danger"><i class="fa fa-remove"></i></a>
                                    @else
                                        <a href="{{asset('panel/support/active/'.$item->id)}}" class="btn-sm btn-success"><i class="fa fa-check"></i></a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>
                <div class="box-footer clearfix">
                    {{$supporters->links('pagination::bootstrap-4')}}
                </div>
            </div>
        </div>
    </div>
    </section>
@stop
<!-- ./wrapper -->
@section('js')

@stop
