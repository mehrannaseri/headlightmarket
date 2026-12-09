{{-- Glyph of a floating contact type (App\Models\FloatingContact::TYPES), drawn in currentColor. $type --}}
<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($type)
        @case('whatsapp')
            <path d="M3.5 20.5l1.3-4.4A8.9 8.9 0 1 1 8 19.3z"/>
            <path d="M9.2 7.9c.3-.3.8-.3 1 .1l.8 1.7c.1.3 0 .6-.2.8l-.5.5c.6 1.3 1.6 2.3 2.9 2.9l.5-.5c.2-.2.5-.3.8-.2l1.7.8c.4.2.5.7.1 1-.9 1-2.2 1.2-3.4.6a9 9 0 0 1-4.3-4.3c-.6-1.2-.4-2.5.6-3.4z" fill="currentColor" stroke="none"/>
            @break
        @case('telegram')
            <path d="M21 3.5L2.8 10.6c-.9.4-.9 1.2 0 1.5l4.5 1.4 1.7 5.4c.2.7.9.9 1.4.4l2.5-2.3 4.6 3.4c.7.5 1.5.1 1.7-.7L21.9 4.6c.2-.9-.3-1.4-.9-1.1z"/>
            <path d="M7.3 13.5L17 7.4l-7.5 7.3"/>
            @break
        @case('rubika')
            <path d="M12 2.6l8.1 4.7v9.4L12 21.4l-8.1-4.7V7.3z"/>
            <path d="M3.9 7.3L12 12l8.1-4.7M12 12v9.4"/>
            @break
        @case('bale')
            <path d="M12 3.5a8.5 8.5 0 0 1 0 17H4.5a1 1 0 0 1-1-1V12A8.5 8.5 0 0 1 12 3.5z"/>
            <path d="M8.5 10.5h7M8.5 14h4.5"/>
            @break
        @case('eitaa')
            <path d="M20.5 12a8.5 8.5 0 1 1-3.3-6.7"/>
            <path d="M7.8 12.6h8.4a4.2 4.2 0 1 0-1.3 3"/>
            @break
        @case('instagram')
            <rect x="3.5" y="3.5" width="17" height="17" rx="5"/>
            <circle cx="12" cy="12" r="4"/>
            <circle cx="17.2" cy="6.8" r=".6" fill="currentColor"/>
            @break
        @case('phone')
            <path d="M5.2 3.5h3l1.6 4-2 1.3a11 11 0 0 0 5.4 5.4l1.3-2 4 1.6v3a2 2 0 0 1-2.2 2A16.5 16.5 0 0 1 3.2 5.7a2 2 0 0 1 2-2.2z"/>
            @break
        @case('chat')
            <path d="M20.5 11.5a8 8 0 0 1-11.7 7.1L3.5 20l1.4-4.6A8 8 0 1 1 20.5 11.5z"/>
            <path d="M8.5 11.5h.01M12 11.5h.01M15.5 11.5h.01" stroke-width="2.6"/>
            @break
        @case('close')
            <path d="M6 6l12 12M18 6L6 18"/>
            @break
        @default
            <path d="M10 14a4.5 4.5 0 0 0 6.4 0l3-3A4.5 4.5 0 0 0 13 4.6l-1 1"/>
            <path d="M14 10a4.5 4.5 0 0 0-6.4 0l-3 3a4.5 4.5 0 0 0 6.4 6.4l1-1"/>
    @endswitch
</svg>
