@if(($variant ?? 'alert') === 'badge')
    @if($pendingOrderCount > 0)
        <span class="label label-warning pull-left" title="سفارش‌های در انتظار تأیید" aria-label="{{ $pendingOrderCount }} سفارش در انتظار تأیید">{{ number_format($pendingOrderCount) }}</span>
    @endif
@elseif($canSeeOrderReminders)
    @php
        $reminders = [
            'pending' => ['warning', 'در انتظار تأیید', 'پرداخت انجام شده؛ سفارش‌ها را بررسی و تأیید کنید.'],
            'accepted' => ['warning', 'تأییدشده', 'کالاها را آماده و ارسال کنید و کد رهگیری را ثبت کنید.'],
            'shipping' => ['info', 'ارسال‌شده', 'تحویل سفارش‌ها را پیگیری کنید و پس از اطمینان از تحویل، وضعیت را تکمیل‌شده قرار دهید.'],
        ];
    @endphp
    {{-- only statuses that actually have orders waiting --}}
    @foreach(\App\Enums\OrderStatus::followUpStatuses() as $key => $status)
        @php $count = $followUpOrderCounts[$status->value] ?? 0; @endphp
        @if($count > 0)
            <div class="alert alert-{{ $reminders[$key][0] }} order-reminder" role="alert">
                <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                <strong>{{ number_format($count) }} سفارش {{ $reminders[$key][1] }} دارید.</strong>
                <p>{{ $reminders[$key][2] }}</p>
                <a class="order-reminder__link" href="{{ url('panel/orders?status='.$key) }}">مشاهده و پیگیری سفارش‌ها</a>
            </div>
        @endif
    @endforeach
@endif
