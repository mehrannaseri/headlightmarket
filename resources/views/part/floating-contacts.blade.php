{{-- Floating contact buttons, managed in panel/support/floating: one button opens its chat directly, several fold behind a toggle --}}
@php $floatingContacts = \App\Models\FloatingContact::visible(); @endphp
@if($floatingContacts->isNotEmpty())
    @php $multi = $floatingContacts->count() > 1; @endphp
    <div class="hl-fab {{ $multi ? 'hl-fab--multi' : '' }}" id="hl-fab">
        <div class="hl-fab__list" id="hl-fab-list">
            @foreach($floatingContacts as $contact)
                <a class="hl-fab__item" href="{{ $contact->url }}" style="--fab-color: {{ $contact->color }}; --i: {{ $loop->remaining }}"
                   @unless(\Illuminate\Support\Str::startsWith($contact->url, 'tel:')) target="_blank" rel="noopener nofollow" @endunless
                   aria-label="{{ $contact->label }} {{ config('setting.brand.name') }}" data-fab-type="{{ $contact->type }}">
                    <span class="hl-fab__label">{{ $contact->label }}</span>
                    <span class="hl-fab__icon hl-fab__icon--{{ $contact->type }}">
                        @if($contact->icon)
                            <img src="{{ \App\Libraries\Helper::image($contact->icon) }}" width="52" height="52" alt="">
                        @else
                            @include('part.contact-icon', ['type' => $contact->type])
                        @endif
                    </span>
                </a>
            @endforeach
        </div>
        @if($multi)
            <button type="button" class="hl-fab__toggle" aria-expanded="false" aria-controls="hl-fab-list" aria-label="ارتباط با ما">
                <span class="hl-fab__toggle-open">@include('part.contact-icon', ['type' => 'chat'])</span>
                <span class="hl-fab__toggle-close">@include('part.contact-icon', ['type' => 'close'])</span>
            </button>
            <script>
                (function(){
                    var fab = document.getElementById('hl-fab'), toggle = fab.querySelector('.hl-fab__toggle');
                    function set(open){ fab.classList.toggle('is-open', open); toggle.setAttribute('aria-expanded', open); }
                    toggle.addEventListener('click', function(){ set(! fab.classList.contains('is-open')); });
                    document.addEventListener('click', function(e){ if(! fab.contains(e.target)) set(false); });
                    document.addEventListener('keydown', function(e){ if(e.key === 'Escape') set(false); });
                })();
            </script>
        @endif
    </div>
@endif
