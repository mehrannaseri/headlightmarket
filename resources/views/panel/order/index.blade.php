@extends('panel.part.master')

@section('css')
    <link rel="stylesheet" type="text/css" media="all" href="{{asset('dist/aqua/theme.css')}}" title="Aqua" />
    <style>
        .datepicker-plot-area{
            z-index: 9999 !important;
        }
        .calendar{
            z-index: 9999 !important;
        }
        .alert.order-filter-notice a.order-filter-reset,
        .alert.order-filter-notice a.order-filter-reset:visited {
            display: inline-block;
            margin-inline-start: 12px;
            padding: 6px 12px;
            border: 1px solid #17406d;
            border-radius: 6px;
            background: #fff;
            color: #17406d !important;
            font-weight: 700;
            text-decoration: none;
        }
        .alert.order-filter-notice a.order-filter-reset:hover,
        .alert.order-filter-notice a.order-filter-reset:focus {
            background: #17406d;
            color: #fff !important;
            text-decoration: underline;
        }
        .alert.order-filter-notice a.order-filter-reset:focus-visible {
            outline: 3px solid #17406d;
            outline-offset: 3px;
        }
    </style>
@stop

@section('content')
    <section class="content">
    @if($filterStatus)
        <div class="alert alert-info order-filter-notice">سفارش‌های {{ \App\Enums\OrderStatus::forHuman($filterStatus) }}
            <a class="order-filter-reset" href="{{ url('panel/orders') }}">نمایش همه سفارش‌ها</a>
        </div>
    @endif
    <div class="row">
        <div class="col-md-12">
            <button onclick="printAllAccepted()" class="btn btn-success"> چاپ انبوه آدرس ها</button>
            <div class="box">

                <div class="box-body table-responsive">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>تاریخ</th>
                            <th>شماره سفارش</th>
                            <th>سفارش دهنده</th>
                            <th>شماره موبایل</th>
                            <th>مبلغ</th>
                            <th>وضعیت</th>
                            <th></th>
                        </tr>
                        @foreach($orders as $item)
                            <?php
                                $class = '';
                                if($item->status == \App\Enums\OrderStatus::PENDING)
                                    $class = 'label-info';
                                elseif($item->status == \App\Enums\OrderStatus::ACCEPTED)
                                    $class = 'label-warning';
                                elseif($item->status == \App\Enums\OrderStatus::COMPLETED)
                                    $class = 'label-success';
                                elseif($item->status == \App\Enums\OrderStatus::SHIPPING)
                                    $class = 'label-primary';
                                else
                                    $class = 'label-danger';
                                ?>
                            <tr>
                                <td>{{$item->id}}</td>
                                <td>{{\Morilog\Jalali\Jalalian::fromDateTime($item->created_at)->format('H:i:s Y-m-d')}}</td>
                                <td>{{$item->factor_code}}</td>
                                <td>{{$item->customer['name']}}</td>
                                <td>{{optional($item->cart->owner)->mobile}}</td>
                                <td>{{number_format($item->payable)}}</td>
                                <td><span class="label {{$class}}">
                                        {{$item->status->name}}
                                    </span>
                                </td>
                                <td>
                                   <a title="جزییات سفارش" href="{{asset('panel/orders/detail/'.$item->id)}}" class="btn-sm btn-info"><i class="success fa fa-eye"></i></a>

                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>
                <div class="box-footer clearfix">
                    {{$orders->links('pagination::bootstrap-4')}}
                </div>
            </div>
        </div>
    </div>
    </section>
@stop
<!-- ./wrapper -->
@section('js')
    <script src="{{asset('js/sweetalert2.all.min.js')}}"></script>
    <script>
        var url = '{{asset("/panel/orders/")}}';
        var fontUrl = 'url({{asset('/css/fonts/IRANSansWebMedium.ttf')}})';
        // sender block of the shipping labels: the address managed in panel/support/contact
        var printSender = @json(\App\Models\Contact::shippingSender());
    </script>
    <script type="text/javascript" src="{{asset('dist/js/printer.js?v=2')}}"></script>
<script>
</script>
@stop
