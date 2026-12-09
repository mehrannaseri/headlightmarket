<footer class="mp-footer">
    <div class="mp-footer__news">
        <div class="mp-footer__news-text">
            <span class="mp-footer__news-icon"><i class="far fa-lightbulb"></i></span>
            <div>
                <p class="mp-footer__news-title">از تخفیف‌ها و چراغ‌های جدید {{config('setting.brand.name')}} باخبر شوید</p>
                <small>اولین نفری باشید که از پیشنهادهای ویژه و موجودی‌های تازه مطلع می‌شود.</small>
            </div>
        </div>
        <form method="post" id="signup" name="signup" class="send-mail mp-footer__news-form">
            <input id="txtemail" name="txtemail" type="email" placeholder="ایمیل خود را وارد کنید" required="">
            <button name="submit" onclick="return subscribe_newsletter('{{URL::asset('')}}');" type="button">عضویت</button>
        </form>
    </div>

    <div class="mp-footer__grid">
        <div class="mp-footer__about">
            <a class="mp-footer__brand" href="{{asset('/')}}">@include('part.logo', ['uid' => 'f', 'size' => 'lg'])</a>
            <p>
                {{config('setting.brand.name')}}، {{config('setting.brand.tagline')}}؛ عرضه‌کننده‌ی انواع چراغ جلو، چراغ عقب (خطر)، کاسه چراغ، طلق، چراغ مه‌شکن و لامپ‌های LED و زنون برای خودروهای داخلی و خارجی.
                هدف ما این است که قطعه‌ی درست را با بهترین قیمت، ضمانت اصالت و ارسال سریع به دست شما برسانیم تا با خیال راحت و دید بهتر رانندگی کنید.
            </p>
            <ul class="mp-footer__social">
                {!! \App\Libraries\Helper::socials() !!}
            </ul>
        </div>

        <div class="mp-footer__col">
            <p class="mp-footer__title">دسترسی سریع</p>
            <ul class="mp-footer__links">
                <li><a href="{{asset('/')}}">صفحه اصلی</a></li>
                <li><a href="{{asset('tracking')}}">پیگیری سفارش</a></li>
                <li><a href="{{asset('blog')}}">وبلاگ</a></li>
                <li><a href="{{ Auth::guard('customer')->check() ? asset('/client') : asset('/login')}}">حساب کاربری</a></li>
                <li><a href="{{ asset('/cart')}}">سبد خرید</a></li>
                <li><a href="{{route('search', ['q' => 'کاسه چراغ'])}}">کاسه چراغ</a></li>
                <li><a href="{{route('search', ['q' => 'لامپ LED'])}}">لامپ LED و زنون</a></li>
            </ul>
        </div>

        <div class="mp-footer__col">
            <p class="mp-footer__title">راه های ارتباط با ما</p>
            <div class="footer_contact mp-footer__contact">
                {!! \App\Libraries\Helper::contact() !!}
            </div>
        </div>

        <div class="mp-footer__col mp-footer__trust">
            <p class="mp-footer__title">نمادهای اعتماد</p>
            <div class="mp-trust">
                <a class="mp-trust__item" referrerpolicy='origin' target='_blank' href='https://trustseal.enamad.ir/?id=7716723&Code=HWce1IfnlZmZLTgRNaC6hgVU2csZ33Ef'>
                    <img referrerpolicy='origin'
                         src="{{asset('img/site/ENAMAD.png')}}" width="70" height="80" loading="lazy" alt='نماد اعتماد الکترونیکی'
                         style='cursor:pointer' Code='HWce1IfnlZmZLTgRNaC6hgVU2csZ33Ef'></a>
                <!-- <span class="mp-trust__item">
                    <img referrerpolicy='origin' id = 'rgvjfukzsizpsizprgvjesgt' style = 'cursor:pointer'
                         onclick = 'window.open("https://logo.samandehi.ir/Verify.aspx?id=369930&p=xlaogvkapfvlpfvlxlaoobpd", "Popup","toolbar=no, scrollbars=no, location=no, statusbar=no, menubar=no, resizable=0, width=450, height=630, top=30")'
                         width="70" height="80" loading="lazy" alt = 'نماد ساماندهی' src = 'https://logo.samandehi.ir/logo.aspx?id=369930&p=qftiwlbqbsiybsiyqftilyma' />
                </span>
                <span class="mp-trust__item">
                    <script src="https://www.zarinpal.com/webservice/TrustCode" type="text/javascript"></script>
                </span>
                <a class="mp-trust__item" onclick="window.open('https://panel.aqayepardakht.ir/trustGateway/34705',null,'width=400, height=600, scrollbars=no, resizable=no')" href="javascript:void(0)">
                    <img src="{{asset('img/site/aqayepardakht-trustlogo.svg')}}" width="70" height="80" loading="lazy" alt="آقای پرداخت"></a>
                -->
<a class="mp-trust__item" onclick="window.open('https://bitpay.ir/certificate-366623-moboplus-shop.ir',null,'width=400, height=600, scrollbars=no, resizable=no')" href="javascript:void(0)">
                    <img src="{{asset('img/site/bitpay-trusted-logo.svg')}}" width="70" height="80" loading="lazy" alt="بیت پی"></a>
            </div>
        </div>
    </div>

    <div class="mp-footer__bottom">
        <span>تمامی حقوق این سایت متعلق به فروشگاه اینترنتی {{config('setting.brand.name')}} است.</span>
        <button type="button" class="mp-totop" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" aria-label="بازگشت به بالا">
            <i class="fas fa-arrow-up"></i>
        </button>
    </div>
</footer>
<?php
//$fix_supporters = \App\Libraries\Helper::fix_supporter();
$cart = \App\Models\Cart::getActive();

?>
<nav class="mobile_menu mp-tabbar">
    <a href="{{asset('/')}}" class="{{ request()->is('/') ? 'is-active' : '' }}"><i class="fas fa-home"></i><span>خانه</span></a>
    <a id="show-megamenu-mobile"><i class="fas fa-th-large"></i><span>دسته‌بندی</span></a>
    <a onclick="openMenuBox('search_box')"><i class="fas fa-search"></i><span>جستجو</span></a>
    <a href="{{ asset('/cart')}}" class="{{ request()->is('cart') ? 'is-active' : '' }}"><span class="mp-tabbar__icon"><i class="fas fa-shopping-bag"></i><span id="cartBadgeFooter" class="badge">{{$cart ? $cart->items->count() : 0}}</span></span><span>سبد خرید</span></a>
    <a href="{{ Auth::guard('customer')->check() ? asset('/client') : asset('/login')}}" class="{{ request()->is('client*') || request()->is('login') ? 'is-active' : '' }}"><i class="fas fa-user"></i><span>حساب من</span></a>
</nav>
<div class="mobile_menu_box search_box mp-search-sheet">
    <div class="top_part">
        <span onclick="openMenuBox('search_box')"><i class="fa fa-times"></i></span>
        @include('part.logo', ['uid' => 's', 'size' => 'sm'])
    </div>
    <div class="box_content">
        <form action="{{route('search')}}" class="mp-search">
            <i class="fas fa-search mp-search__icon"></i>
            <input type="search" name="q" placeholder="چراغ چه خودرویی رو می‌خوای؟">
            <button type="submit">جستجو</button>
        </form>
    </div>
</div>
<a aria-label="پشتیبانی از طریق واتساپ" href="https://api.whatsapp.com/send?phone={{config('setting.whatsapp')}}" class="my_whatsapp" target="_blank" rel="noopener">
    <img src="{{asset('img/site/whatsapp-logo.svg')}}" width="52" height="52" alt="پشتیبانی واتساپ {{config('setting.brand.name')}}">
</a>
<script rel="preload" as="script" src="{{asset('js/jquery.min.js')}}"></script>
<script async src="{{asset('js/so_megamenu.js')}}"></script>
<script src="{{asset('js/jquery-match-height.js')}}"></script>
<script src="{{asset('js/formatter.js')}}"></script>
<script defer src="{{asset('js/public.js?v=2')}}"></script>
<script defer src="{{asset('js/notify.min.js')}}"></script>
<script defer src="{{asset('js/theme-2026.js?v=2.2')}}"></script>
<script defer src="{{asset('js/dropdown-2026.js?v=1')}}"></script>
<script type="text/javascript">
    LazyLoad=function(e){function t(t,n){var s,c=e.createElement(t);for(s in n)n.hasOwnProperty(s)&&c.setAttribute(s,n[s]);return c}function n(e){var t,n,s=i[e];s&&(t=s.callback,n=s.urls,n.shift(),u=0,n.length||(t&&t.call(s.context,s.obj),i[e]=null,f[e].length&&c(e)))}function s(){var t=navigator.userAgent;o={async:e.createElement("script").async===!0},(o.webkit=/AppleWebKit\//.test(t))||(o.ie=/MSIE|Trident/.test(t))||(o.opera=/Opera/.test(t))||(o.gecko=/Gecko\//.test(t))||(o.unknown=!0)}function c(c,u,h,g,d){var y,p,b,k,m,v,j=function(){n(c)},w="css"===c,T=[];if(o||s(),u)if(u="string"==typeof u?[u]:u.concat(),w||o.async||o.gecko||o.opera)f[c].push({urls:u,callback:h,obj:g,context:d});else for(y=0,p=u.length;p>y;++y)f[c].push({urls:[u[y]],callback:y===p-1?h:null,obj:g,context:d});if(!i[c]&&(k=i[c]=f[c].shift())){for(l||(l=e.head||e.getElementsByTagName("head")[0]),m=k.urls.concat(),y=0,p=m.length;p>y;++y)v=m[y],w?b=o.gecko?t("style"):t("link",{href:v,rel:"stylesheet"}):(b=t("script",{src:v}),b.async=!1),b.className="lazyload",b.setAttribute("charset","utf-8"),o.ie&&!w&&"onreadystatechange"in b&&!("draggable"in b)?b.onreadystatechange=function(){/loaded|complete/.test(b.readyState)&&(b.onreadystatechange=null,j())}:w&&(o.gecko||o.webkit)?o.webkit?(k.urls[y]=b.href,r()):(b.innerHTML='@import "'+v+'";',a(b)):b.onload=b.onerror=j,T.push(b);for(y=0,p=T.length;p>y;++y)l.appendChild(T[y])}}function a(e){var t;try{t=!!e.sheet.cssRules}catch(s){return u+=1,void(200>u?setTimeout(function(){a(e)},50):t&&n("css"))}n("css")}function r(){var e,t=i.css;if(t){for(e=h.length;--e>=0;)if(h[e].href===t.urls[0]){n("css");break}u+=1,t&&(200>u?setTimeout(r,50):n("css"))}}var o,l,i={},u=0,f={css:[],js:[]},h=e.styleSheets;return{css:function(e,t,n,s){c("css",e,t,n,s)},js:function(e,t,n,s){c("js",e,t,n,s)}}}(this.document);

    var lazyloadCallback = function() {
        LazyLoad.js([
            '{{asset('js/lazy.min.js')}}'
        ]);
    };
    window.addEventListener('load', lazyloadCallback);

</script>
