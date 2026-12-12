@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="invoice">
    <div class="row">

        <div class="col-md-12">

            <div class="box box-widget widget-user">

                <div class="box-footer">
                    <div class="row">
                        <div class="col-sm-3 border-right">
                            <div class="description-block">
                                <span class="description-text">مشتری </span>
                                <h5 class="description-header">{{$order->customer['name']}}</h5>
                            </div>

                        </div>
                        <div class="col-sm-3 border-right">
                            <div class="description-block">
                                <span class="description-text">موبایل</span>
                                <h5 class="description-header">{{$order->customer['mobile']}}</h5>
                            </div>

                        </div>
                        <div class="col-sm-3 border-right">
                            <div class="description-block">
                                <span class="description-text">شماره سفارش</span>
                                <h5 class="description-header">{{$order->factor_code}}</h5>
                            </div>

                        </div>

                        <div class="col-sm-3 border-right">
                            <div class="description-block">
                                <span class="description-text">مبلغ</span>
                                <h5 class="description-header">{{number_format($order->payable) }} تومان</h5>
                            </div>
                        </div>
                        <div class="col-sm-3 border-right">
                            <div class="description-block">
                                <span class="description-text">هزینه ارسال</span>
                                <h5 class="description-header">{{number_format($order->shipping) }} تومان</h5>
                            </div>
                        </div>
                        <div class="col-sm-3 border-right">
                            <div class="description-block">
                                <span class="description-text">تخفیف</span>
                                <h5 class="description-header">{{number_format($order->discount) }} تومان</h5>
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="description-block">
                                <span class="description-text">تعداد آیتم های سفارش</span>
                                <h5 class="description-header">{{$order->cart->items->count()}}</h5>
                            </div>

                        </div>
                        <div class="col-sm-3">
                            <div class="description-block">
                                <span class="description-text">مقصد</span>
                                <h5 class="description-header">{{$order->address->city->title}}</h5>
                            </div>

                        </div>
                        <div class="col-sm-3">
                            <div class="description-block">
                                <span class="description-text">تاریخ سفارش</span>
                                <h5 class="description-header">{{\Morilog\Jalali\Jalalian::fromDateTime($order->created_at)->format('H:i:s Y-m-d')}}</h5>
                            </div>

                        </div>
                        <div class="col-sm-3">
                            <div class="description-block">
                                <span class="description-text">رهگیری پست</span>
                                <a href="https://tracking.post.ir?id={{$order->tracking}}" target="_blank"> <h5 class="description-header">{{$order->tracking}}</h5></a>
                            </div>

                        </div>

                    </div>

                </div>
            </div>

        </div>
        <div class="col-md-12">

            <div class="box">
                <div class="box-header">
                    <h3 class="box-title">توضیحات</h3>
                </div>

                <div class="box-body table-responsive no-padding">
                    @include('panel.order.notes', ['order' => $order])
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="row">
                <div class="box col-md-6">
                    <div class="box-header">
                        <h3 class="box-title"> لینک نظرسنجی</h3>
                    </div>

                    <div class="box-body table-responsive no-padding">
                        <a href="{{url('s/'.$slug)}}" target="_blank">{{$slug}}</a>
                    </div>
                </div>
            </div>


        </div>

        <div class="col-md-12">

            <div class="box">
                <div class="box-header">
                    <h3 class="box-title">آدرس</h3>
                </div>

                <div class="box-body table-responsive no-padding">
                    <table class="table table-hover">
                        <tbody><tr>
                            <th>استان</th>
                            <th>شهر</th>
                            <th>کد پستی</th>
                            <th>آدرس</th>
                        </tr>
                            <tr>
                                <td>{{$order->address->city->province->title}}</td>
                                <td>{{$order->address->city->title}}</td>
                                <td>{{$order->address->zip_code}}</td>
                                <td>{{$order->address->detail}}</td>
                            </tr>
                        </tbody></table>
                </div>
            </div>
        </div>
        <div class="col-md-12">

            <div class="box">
                <div class="box-header">
                    <h3 class="box-title">جزییات سفارش</h3>
                </div>

                <div class="box-body table-responsive no-padding">
                    <table class="table table-hover">
                        <tbody><tr>
                            <th>محصول</th>
                            <th>تعداد</th>
                            <th>مبلغ</th>
                            <th>تخفیف</th>
                            <th>وضعیت نظرسنجی</th>
                        </tr>
                        @foreach($order->cart->items as $item)
                            <tr>
                                <td>{{$item->product->name}} {{$item->variant ? ' - '.$item->variant->title : ''}}</td>
                                <td>{{$item->quantity}}</td>
                                <td>{{number_format($item->amount)}}</td>
                                <td>{{number_format($item->discount)}}</td>
                                <td>
                                    @if($item->satisfaction)
                                        <i class="fa fa-check" style="font-size: 25px; color: green"></i>
                                    @else
                                        <i class="fa fa-close" style="font-size: 25px; color: red"></i>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody></table>
                </div>

            </div>


        </div>
    </div>
        <div class="row no-print">

            <div class="col-xs-12">
                @if($order->status == \App\Enums\OrderStatus::PENDING)
                <a href="{{url("/panel/orders/{$order->id}/".\App\Enums\OrderStatus::ACCEPTED->name)}}" class="btn btn-success pull-right"><i class="fa fa-credit-check"></i>     قبول سفارش
                </a>
                @elseif($order->status == \App\Enums\OrderStatus::ACCEPTED)
                    <button type="button" onclick="completeOrder('{{\App\Enums\OrderStatus::SHIPPING->name}}')" class="btn btn-success pull-right"><i class="fa fa-credit-check"></i> ارسال سفارش
                    </button>
                @endif
                @if($order->status == \App\Enums\OrderStatus::SHIPPING)
                    <a href="{{url("/panel/orders/{$order->id}/".\App\Enums\OrderStatus::COMPLETED->name)}}" class="btn btn-success pull-right"><i class="fa fa-credit-check"></i> تکمیل سفارش
                    </a>
                @endif
                <a href="{{url("/panel/orders/satisfaction/{$order->id}")}}" class="btn btn-info pull-right" style="margin-right: 5px;">
                    <i class="fa fa-link"></i>ارسال لینک نظر سنجی
                </a>
                <button type="button" onclick="printAddress({{$order->address->toJson()}}, {{json_encode($order->customer)}}, {{json_encode((object)$order->displayNotes())}})" class="btn btn-warning pull-right" style="margin-right: 5px;">
                    <i class="fa fa-print"></i> چاپ آدرس
                </button>
                <button type="button" class="btn btn-primary pull-right" style="margin-right: 5px;">
                    <i class="fa fa-download"></i> چاپ فاکتور
                </button>
                    <a style="margin-right: 5px;" href="{{url("/panel/orders/{$order->id}/".\App\Enums\OrderStatus::CANCELED->name)}}" class="btn btn-danger"><i class="fa fa-credit-check"></i>     رد سفارش
                    </a>
            </div>

        </div>
    </section>
@stop
<!-- ./wrapper -->
@section('js')

    <script src="{{asset('js/sweetalert2.all.min.js')}}"></script>
    <script>
        var url = '{{asset("/panel/orders/{$order->id}/")}}';
        var fontUrl = 'url({{asset('/css/fonts/IRANSansWebMedium.ttf')}})';
        // sender block of the shipping labels: the address managed in panel/support/contact
        var printSender = @json(\App\Models\Contact::shippingSender());
    </script>
    <script type="text/javascript" src="{{asset('dist/js/printer.js?v=2')}}"></script>
<script>

    var orderId = {{$order->id}};
   async function completeOrder(status) {
       const {value: tracking} = await Swal.fire({
           title           : "رهگیری پست",
           input           : "text",
           inputLabel      : "کد رهگیری مرسوله را وارد کنید",
           inputPlaceholder: ""
       });

       $.ajax({
           url: url+'/'+status+'?reason='+tracking,
           data: {
           },
           type : 'GET',
           success: function(result){

               window.location.reload();

           },
           error: function(result){
           }
       });

   }

    async function cancelOrder(status) {
        const {value: reason} = await Swal.fire({
            title           : "دلیل کنسل",
            input           : "textarea",
            inputLabel      : "دلیل کنسل شدن سفارش را بنویسید",
            inputPlaceholder: ""
        });

        $.ajax({
            url: url+'/'+status+'?reason='+reason,
            data: {
            },
            type : 'GET',
            success: function(result){

                window.location.reload();

            },
            error: function(result){
            }
        });

    }


</script>
@stop
