@extends('panel.part.master')

@section('content')
    <section class="content">
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">مدیریت نظرات خریداران</h3>
            </div>
            <div class="box-body">
                <form method="get" action="{{ route('panel.buyer-comments.index') }}" class="form-inline">
                    <div class="form-group">
                        <label for="status">وضعیت</label>
                        <select name="status" id="status" class="form-control">
                            <option value="">همه</option>
                            @foreach([1 => 'منتظر ثبت نظر', 2 => 'در انتظار تأیید', 3 => 'تأییدشده'] as $value => $label)
                                <option value="{{ $value }}" {{ (string) request('status') === (string) $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="order_id">شناسه سفارش</label>
                        <input type="number" min="1" name="order_id" id="order_id" class="form-control" value="{{ request('order_id') }}">
                    </div>
                    <button type="submit" class="btn btn-primary">فیلتر</button>
                    <a href="{{ route('panel.buyer-comments.index') }}" class="btn btn-default">نمایش همه</a>
                </form>
            </div>
            <div class="box-body table-responsive">
                <table class="table table-bordered">
                    <thead><tr>
                        <th>#</th><th>تاریخ</th><th>سفارش</th><th>خریدار</th><th>کالا</th>
                        <th>رضایت</th><th>پیشنهاد خرید</th><th>متن نظر</th><th>وضعیت</th><th>عملیات</th>
                    </tr></thead>
                    <tbody>
                    @forelse($comments as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->created_at ? \Morilog\Jalali\Jalalian::fromDateTime($item->created_at)->format('Y/m/d H:i') : '—' }}</td>
                            <td>
                                @if($item->order)
                                    <a href="{{ url('panel/orders/detail/'.$item->order_id) }}">{{ $item->order->factor_code ?: $item->order_id }}</a>
                                @else
                                    {{ $item->order_id }} (سفارش در دسترس نیست)
                                @endif
                            </td>
                            <td>{{ data_get($item, 'order.customer.name') ?? data_get($item, 'order.cart.owner.name') ?? '—' }}<br>
                                {{ data_get($item, 'order.cart.owner.mobile') ?? data_get($item, 'order.customer.mobile') ?? '—' }}</td>
                            <td>{{ data_get($item, 'cart_item.product.name') ?? 'کالا در دسترس نیست' }}</td>
                            <td>{{ $item->satisfaction_percentage !== null ? $item->satisfaction_percentage.'٪' : '—' }}</td>
                            <td>{{ $item->suggest_buying === null ? 'بدون پاسخ' : ((int) $item->suggest_buying === 1 ? 'پیشنهاد می‌کند' : 'پیشنهاد نمی‌کند') }}</td>
                            <td style="white-space: pre-wrap; min-width: 200px; overflow-wrap: anywhere">{{ $item->description ?: '—' }}</td>
                            <td>{{ [1 => 'منتظر ثبت نظر', 2 => 'در انتظار تأیید', 3 => 'تأییدشده'][$item->status] ?? 'نامشخص' }}</td>
                            <td>
                                @if(in_array((int) $item->status, [2, 3], true))
                                    <form method="post" action="{{ route('panel.buyer-comments.update', $item) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="{{ (int) $item->status === 3 ? 2 : 3 }}">
                                        <button type="submit" class="btn btn-sm {{ (int) $item->status === 3 ? 'btn-warning' : 'btn-success' }}">{{ (int) $item->status === 3 ? 'لغو تأیید' : 'تأیید نظر' }}</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="text-center">نظری برای نمایش وجود ندارد.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="box-footer clearfix">{{ $comments->links('pagination::bootstrap-4') }}</div>
        </div>
    </section>
@endsection
