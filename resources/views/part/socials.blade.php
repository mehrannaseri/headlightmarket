{{-- Footer "follow us" block: the networks managed in panel/support/social; left out when there are none --}}
@php $socials = \App\Models\Social::visible(); @endphp
@if($socials->isNotEmpty())
    <div class="mp-footer__follow">
        <p class="mp-footer__title">ما را در شبکه‌های اجتماعی دنبال کنید</p>
        <ul class="mp-footer__social">
            @foreach($socials as $social)
                <li>
                    <a href="{{ $social->link }}" target="_blank" rel="nofollow external noopener noreferrer" title="{{ $social->name }}" aria-label="{{ $social->name }}">
                        <img src="{{ \App\Libraries\Helper::image($social->icon) }}" width="40" height="40" loading="lazy" alt="{{ $social->name }} {{ config('setting.brand.name') }}">
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
@endif
