{{-- Footer trust seals and licences, managed in panel/trust-badges; the column is left out when none is active --}}
@php $trustBadges = \App\Models\TrustBadge::visible(); @endphp
@if($trustBadges->isNotEmpty())
    <div class="mp-footer__col mp-footer__trust">
        <p class="mp-footer__title">نمادهای اعتماد</p>
        <div class="mp-trust">
            @foreach($trustBadges as $badge)
                @if($badge->type == 'code')
                    {{-- the issuer's own snippet, entered by an admin --}}
                    <span class="mp-trust__item">{!! $badge->code !!}</span>
                @elseif($badge->link)
                    <a class="mp-trust__item" href="{{ $badge->link }}" target="_blank" rel="noopener" referrerpolicy="origin" title="{{ $badge->title }}"
                       @if($badge->popup) onclick="window.open(this.href, 'trust_badge', 'toolbar=no, scrollbars=no, location=no, menubar=no, resizable=no, width=450, height=630, top=30'); return false;" @endif>
                        <img src="{{ $badge->image_url }}" width="70" height="80" loading="lazy" referrerpolicy="origin" alt="{{ $badge->title }}">
                    </a>
                @else
                    <span class="mp-trust__item" title="{{ $badge->title }}">
                        <img src="{{ $badge->image_url }}" width="70" height="80" loading="lazy" referrerpolicy="origin" alt="{{ $badge->title }}">
                    </span>
                @endif
            @endforeach
        </div>
    </div>
@endif
