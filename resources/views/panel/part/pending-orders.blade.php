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
    @foreach(\App\Enums\OrderStatus::followUpStatuses() as $key => $status)
            <div class="alert alert-{{ $reminders[$key][0] }} order-reminder" role="alert">
                <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                <strong>{{ number_format($followUpOrderCounts[$status->value] ?? 0) }} سفارش {{ $reminders[$key][1] }} دارید.</strong>
                <p>{{ ($followUpOrderCounts[$status->value] ?? 0) > 0 ? $reminders[$key][2] : 'در حال حاضر سفارشی در این وضعیت نیاز به پیگیری ندارد.' }}</p>
                <a class="order-reminder__link" href="{{ url('panel/orders?status='.$key) }}">مشاهده و پیگیری سفارش‌ها</a>
            </div>
    @endforeach
@endif
