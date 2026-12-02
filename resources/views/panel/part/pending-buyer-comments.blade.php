@if($canSeeBuyerCommentReminders)
    @if(($variant ?? 'alert') === 'badge')
        @if($pendingBuyerCommentCount > 0)
            <span class="label label-warning pull-left" title="دیدگاه‌های خریداران در انتظار تأیید" aria-label="{{ $pendingBuyerCommentCount }} دیدگاه خریداران در انتظار تأیید">{{ number_format($pendingBuyerCommentCount) }}</span>
        @endif
    @else
        <div class="alert alert-warning order-reminder" role="alert">
            <i class="fa fa-comments" aria-hidden="true"></i>
            <strong>{{ number_format($pendingBuyerCommentCount) }} دیدگاه خریداران در انتظار تأیید دارید.</strong>
            <p>{{ $pendingBuyerCommentCount > 0 ? 'دیدگاه‌های خریداران را بررسی و تأیید کنید.' : 'در حال حاضر دیدگاهی در انتظار تأیید نیست.' }}</p>
            <a class="order-reminder__link" href="{{ route('panel.buyer-comments.index', ['status' => 2]) }}">مشاهده و تأیید دیدگاه‌ها</a>
        </div>
    @endif
@endif
