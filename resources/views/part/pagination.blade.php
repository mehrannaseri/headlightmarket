{{-- Endless lists: js/theme-2026.js loads the next page into the list above as this link scrolls near.
     The plain link stays for crawlers, and for when the script can't run. --}}
@if ($paginator->hasMorePages())
    <a class="mp-infinite" rel="next" href="{{ $paginator->nextPageUrl() }}">
        <span class="mp-infinite__spinner" aria-hidden="true"></span>
        <span class="mp-infinite__text">صفحه بعد</span>
    </a>
@endif
