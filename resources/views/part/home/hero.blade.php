{{-- Home hero: copy + animated headlight unit (DRL draws in, lenses ignite, beam fades on, sequential amber indicator) --}}
<section class="hl-hero" aria-labelledby="hlHeroTitle">
    <div class="hl-hero__grid" aria-hidden="true"></div>

    <div class="hl-hero__copy">
        <span class="hl-eyebrow"><i></i>{{config('setting.brand.tagline')}}</span>
        <h2 class="hl-hero__title" id="hlHeroTitle">
            دید بهتر،
            <span>رانندگی امن‌تر</span>
        </h2>
        <p class="hl-hero__text">
            انواع چراغ جلو و عقب، کاسه چراغ، طلق، مه‌شکن و لامپ‌های LED و زنون برای خودروهای داخلی و خارجی؛
            با ضمانت اصالت کالا و ارسال سریع به سراسر ایران.
        </p>
        <div class="hl-hero__actions">
            <a class="mp-btn hl-btn-lg" href="#hlFinder"><i class="fas fa-car"></i>چراغ خودروی من</a>
            <a class="mp-btn mp-btn--ghost hl-btn-lg" href="https://api.whatsapp.com/send?phone={{config('setting.whatsapp')}}" target="_blank" rel="noopener">
                <i class="fab fa-whatsapp"></i>مشاوره رایگان
            </a>
        </div>
        @php($quickCategories = $finderCategories->filter(function($category){ return $category->metaTag; })->take(5))
        @if($quickCategories->isNotEmpty())
            <div class="hl-hero__quick">
                <span>جستجوی پرطرفدار:</span>
                @foreach($quickCategories as $category)
                    <a href="{{\App\Libraries\Helper::link($category)}}">{{$category->title}}</a>
                @endforeach
            </div>
        @endif
    </div>

    <div class="hl-hero__visual" aria-hidden="true">
        <svg class="hl-lamp" viewBox="-140 0 780 400" preserveAspectRatio="xMidYMid meet">
            <defs>
                <linearGradient id="hlBody" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#232a35"/>
                    <stop offset="1" stop-color="#0a0d12"/>
                </linearGradient>
                <linearGradient id="hlBezel" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0" stop-color="#5d6b7e"/>
                    <stop offset=".45" stop-color="#1c222b"/>
                    <stop offset="1" stop-color="#3b4655"/>
                </linearGradient>
                <radialGradient id="hlLens" cx=".42" cy=".4" r=".62">
                    <stop offset="0" stop-color="#ffffff"/>
                    <stop offset=".22" stop-color="#dff7ff"/>
                    <stop offset=".5" stop-color="#7fd6ff"/>
                    <stop offset=".8" stop-color="#1d63c9"/>
                    <stop offset="1" stop-color="#0a1a33"/>
                </radialGradient>
                <radialGradient id="hlLensOff" cx=".42" cy=".4" r=".62">
                    <stop offset="0" stop-color="#3a4656"/>
                    <stop offset="1" stop-color="#0b0f15"/>
                </radialGradient>
                <linearGradient id="hlBeamCone" gradientUnits="userSpaceOnUse" x1="120" y1="0" x2="-260" y2="0">
                    <stop offset="0" stop-color="#e6f9ff" stop-opacity=".85"/>
                    <stop offset=".3" stop-color="#8fe6ff" stop-opacity=".35"/>
                    <stop offset="1" stop-color="#2f8cff" stop-opacity="0"/>
                </linearGradient>
                <radialGradient id="hlPool" cx=".5" cy=".5" r=".5">
                    <stop offset="0" stop-color="#cfefff" stop-opacity=".35"/>
                    <stop offset="1" stop-color="#2f8cff" stop-opacity="0"/>
                </radialGradient>
                <linearGradient id="hlGlass" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0" stop-color="#fff" stop-opacity=".18"/>
                    <stop offset=".4" stop-color="#fff" stop-opacity="0"/>
                </linearGradient>
                <filter id="hlBlur" x="-50%" y="-50%" width="200%" height="200%"><feGaussianBlur stdDeviation="14"/></filter>
                <filter id="hlGlow" x="-50%" y="-200%" width="200%" height="500%">
                    <feGaussianBlur stdDeviation="4" result="b"/>
                    <feMerge><feMergeNode in="b"/><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge>
                </filter>
                <clipPath id="hlHousingClip">
                    <path d="M70 214C96 176 170 158 300 142L540 114C578 110 604 124 606 150L600 206C598 230 582 244 556 248L430 262C396 266 372 284 344 294C324 301 300 303 280 302L170 296C120 293 88 272 74 246C68 234 66 222 70 214Z"/>
                </clipPath>
            </defs>

            {{-- light falling on the road --}}
            <g class="hl-road">
                <ellipse cx="-20" cy="372" rx="300" ry="34" fill="url(#hlPool)"/>
                <path class="hl-road__line" d="M-140 398L170 336" stroke="#ffb020" stroke-width="3" stroke-dasharray="18 22" opacity=".45"/>
            </g>

            {{-- beam --}}
            <g class="hl-beam">
                <path d="M110 196L-260 20L-260 420L40 420Z" fill="url(#hlBeamCone)" filter="url(#hlBlur)"/>
                <path d="M100 206L-260 130L-260 330Z" fill="url(#hlBeamCone)" opacity=".8"/>
            </g>

            {{-- housing --}}
            <path d="M70 214C96 176 170 158 300 142L540 114C578 110 604 124 606 150L600 206C598 230 582 244 556 248L430 262C396 266 372 284 344 294C324 301 300 303 280 302L170 296C120 293 88 272 74 246C68 234 66 222 70 214Z"
                  fill="url(#hlBody)" stroke="url(#hlBezel)" stroke-width="3"/>
            <g clip-path="url(#hlHousingClip)">
                {{-- inner chrome bezel and lower chamber --}}
                <path d="M96 226C130 196 200 182 300 170L548 140" fill="none" stroke="#2a323e" stroke-width="1.5"/>
                <path d="M100 262C150 282 230 290 300 286L420 270C470 262 540 256 590 236" fill="none" stroke="#151a22" stroke-width="14"/>

                {{-- projector lenses --}}
                <g class="hl-lens hl-lens--a">
                    <circle cx="300" cy="226" r="50" fill="#141921" stroke="url(#hlBezel)" stroke-width="4"/>
                    <circle cx="300" cy="226" r="38" fill="url(#hlLensOff)"/>
                    <circle class="hl-lens__on" cx="300" cy="226" r="38" fill="url(#hlLens)"/>
                    <circle class="hl-lens__halo" cx="300" cy="226" r="46" fill="none" stroke="#8fe6ff" stroke-width="2" opacity=".6"/>
                </g>
                <g class="hl-lens hl-lens--b">
                    <circle cx="430" cy="212" r="40" fill="#141921" stroke="url(#hlBezel)" stroke-width="4"/>
                    <circle cx="430" cy="212" r="29" fill="url(#hlLensOff)"/>
                    <circle class="hl-lens__on" cx="430" cy="212" r="29" fill="url(#hlLens)"/>
                    <circle class="hl-lens__halo" cx="430" cy="212" r="36" fill="none" stroke="#8fe6ff" stroke-width="2" opacity=".6"/>
                </g>

                {{-- sequential amber indicator --}}
                <g class="hl-signal">
                    <rect x="486" y="226" width="13" height="6" rx="2"/>
                    <rect x="503" y="224" width="13" height="6" rx="2"/>
                    <rect x="520" y="222" width="13" height="6" rx="2"/>
                    <rect x="537" y="220" width="13" height="6" rx="2"/>
                    <rect x="554" y="218" width="13" height="6" rx="2"/>
                </g>

                {{-- glass reflection --}}
                <path d="M60 110H440L290 310H60Z" fill="url(#hlGlass)"/>
            </g>

            {{-- DRL light guide ("eyebrow") --}}
            <path class="hl-drl" d="M98 212C140 184 220 166 320 154L540 128C566 125 584 132 588 148L584 198" fill="none"
                  stroke="#bff1ff" stroke-width="6" stroke-linecap="round" filter="url(#hlGlow)"/>
        </svg>
        <div class="hl-hero__badge hl-hero__badge--a"><strong>LED</strong><small>نور سفید و پرقدرت</small></div>
        <div class="hl-hero__badge hl-hero__badge--b"><strong>زنون</strong><small>دید بیشتر در شب</small></div>
    </div>
</section>
