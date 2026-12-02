@php
    $labels = ['description' => 'توضیحات مشتری', 'cancelReason' => 'دلیل لغو', 'satisfaction' => 'نظرسنجی'];
@endphp
@foreach($order->displayNotes() as $key => $note)
    <div>
        <span class="widget-user-username">{{ $labels[$key] ?? $key }}</span>:
        <span class="widget-user-username">{{ $note }}</span>
    </div>
@endforeach
