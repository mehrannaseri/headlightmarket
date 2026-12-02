<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <title>تایید شماره موبایل - {{config('setting.brand.name')}}</title>
    <meta charset="utf-8">
    <meta name="description" content="ورود به حساب کاربری {{config('setting.brand.name')}}، فروشگاه تخصصی چراغ، کاسه چراغ و لامپ خودرو." />
    <meta name="robots" content="noindex, follow">
    @include('part.head')
  <link rel="stylesheet" href="{{asset('css/auth-2026.css?v=hl1')}}">
</head>
<body class="mp-auth-page">
@include('part.header')
<main class="mp-auth">
        <aside class="mp-auth__brand">
            <a class="mp-auth__logo" href="{{asset('/')}}">@include('part.logo', ['uid' => 'a', 'size' => 'lg'])</a>
            <div>
                <h2>به {{config('setting.brand.name')}} خوش آمدید</h2>
                <p>با یک کد یکبار مصرف وارد شوید؛ بدون نیاز به رمز عبور. اگر حساب ندارید، به صورت خودکار برای شما ساخته می‌شود.</p>
            </div>
            <ul class="mp-auth__perks">
                <li><i class="fas fa-box"></i>پیگیری آسان سفارش‌ها</li>
                <li><i class="fas fa-bolt"></i>خرید سریع‌تر با اطلاعات ذخیره شده</li>
                <li><i class="fas fa-percent"></i>اطلاع از تخفیف‌ها و پیشنهادهای ویژه</li>
            </ul>
        </aside>

        <section class="mp-auth__panel">
            <span class="mp-auth__icon"><i class="fas fa-shield-alt"></i></span>
            <h1 class="mp-auth__title">کد تایید را وارد کنید</h1>
            <p class="mp-auth__subtitle">کد ۵ رقمی به شماره <b>{{$mobile}}</b> پیامک شد.</p>

            <form action="{{asset('validate-otp')}}" method="post" class="formlogin" onsubmit="event.preventDefault(); mpSubmitOtp();">
                {{csrf_field()}}
                <input type="text" id="otp" name="otp" class="mp-otp-real" tabindex="-1" aria-hidden="true"/>
                <div class="mp-otp" id="mpOtp">
                    @for($i = 0; $i < 5; $i++)
                        <input class="mp-otp__box" type="text" inputmode="numeric" maxlength="1" autocomplete="{{$i == 0 ? 'one-time-code' : 'off'}}" aria-label="رقم {{$i + 1}}" {{$i == 0 ? 'autofocus' : ''}}>
                    @endfor
                </div>
                @if($errors->has('otp'))
                    <span class="mp-auth__error error_label"><i class="fas fa-exclamation-circle"></i>{{$errors->first('otp')}}</span>
                @endif

                <button type="submit" class="mp-btn mp-auth__submit" id="mpOtpSubmit"><i class="fas fa-check"></i>تایید و ورود</button>

                <div class="mp-auth__resend">
                    <a class="mp-auth__edit" href="{{asset('login')}}"><i class="fas fa-pen"></i>ویرایش شماره</a>
                    <span id="mpResendWrap">
                        <a href="javascript:void(0)" id="mpResend" class="is-disabled" onclick="mpResend()">ارسال مجدد کد</a>
                        <span id="mpResendTimer">(<b>01:00</b>)</span>
                    </span>
                </div>
            </form>
        </section>
</main>
@include('part.footer')
<script>
    var url = '{{asset('')}}';
    function sendOtp(){
        $.ajax({
            url: url+'validate-otp',
            data: {
                'otp'  : document.getElementById('otp').value ,
                'mobile' : @json($mobile),
            },
            type : 'POST',
            success: function(result){
                $.notify(
                    result.msg,
                    result.class,
                    { position:"right" }
                );
                setTimeout(function(){
                    window.location.replace(result.goto)
                }, 500)
            },
            error: function(result){
                result = JSON.parse(result.responseText);
                console.log(result.class);
                $.notify(
                    result.msg,
                    result.class,
                    { position:"right" }
                );
            }
        });
    }

    function resendOtp(){
        $.ajax({
            url: url+'login',
            data: {
                'mobile' : @json($mobile),
                'resend': true
            },
            type : 'POST',
            success: function(result){
                $.notify(
                    result.msg,
                    result.class,
                    { position:"right" }
                );
            },
            error: function(result){
                result = JSON.parse(result.responseText);
                $.notify(
                    result.message,
                    'danger',
                    { position:"right" }
                );
            }
        });
    }

</script>
<script>
    (function () {
        var boxes = Array.prototype.slice.call(document.querySelectorAll('.mp-otp__box'));
        var real = document.getElementById('otp');
        var wrap = document.getElementById('mpOtp');
        var fa = '۰۱۲۳۴۵۶۷۸۹', ar = '٠١٢٣٤٥٦٧٨٩';
        function digits(v) {
            return (v || '').replace(/[۰-۹]/g, function (c) { return fa.indexOf(c); })
                            .replace(/[٠-٩]/g, function (c) { return ar.indexOf(c); })
                            .replace(/[^0-9]/g, '');
        }
        function sync() {
            real.value = boxes.map(function (b) { return b.value; }).join('');
            boxes.forEach(function (b) { b.classList.toggle('is-filled', b.value !== ''); });
            wrap.classList.remove('is-error');
            if (real.value.length === boxes.length) mpSubmitOtp();
        }
        function fill(from, str) {
            for (var i = 0; i < str.length && from + i < boxes.length; i++) boxes[from + i].value = str[i];
            var next = Math.min(from + str.length, boxes.length - 1);
            boxes[next].focus();
            sync();
        }
        boxes.forEach(function (box, i) {
            box.addEventListener('input', function () {
                var d = digits(box.value);
                box.value = '';
                if (d.length) fill(i, d); else sync();
            });
            box.addEventListener('keydown', function (e) {
                if (e.key === 'Backspace' && !box.value && i > 0) { boxes[i - 1].value = ''; boxes[i - 1].focus(); sync(); e.preventDefault(); }
                if (e.key === 'ArrowLeft' && i < boxes.length - 1) boxes[i + 1].focus();
                if (e.key === 'ArrowRight' && i > 0) boxes[i - 1].focus();
            });
            box.addEventListener('paste', function (e) {
                e.preventDefault();
                fill(i, digits((e.clipboardData || window.clipboardData).getData('text')));
            });
            box.addEventListener('focus', function () { box.select(); });
        });

        var sending = false;
        window.mpSubmitOtp = function () {
            if (sending) return;
            if (real.value.length < boxes.length) { wrap.classList.add('is-error'); return; }
            sending = true;
            var btn = document.getElementById('mpOtpSubmit');
            btn.classList.add('is-loading');
            sendOtp();
            // sendOtp() has no completion hook; allow another try after a moment
            setTimeout(function () { sending = false; btn.classList.remove('is-loading'); }, 1500);
        };

        // resend countdown (the login endpoint allows 2 requests per minute)
        var left = 60, timerEl = document.getElementById('mpResendTimer'), link = document.getElementById('mpResend'), t;
        function tick() {
            if (left <= 0) { clearInterval(t); timerEl.style.display = 'none'; link.classList.remove('is-disabled'); return; }
            var m = Math.floor(left / 60), sec = left % 60;
            timerEl.innerHTML = '(<b>0' + m + ':' + (sec < 10 ? '0' : '') + sec + '</b>)';
            left--;
        }
        function startTimer() { left = 60; timerEl.style.display = ''; link.classList.add('is-disabled'); clearInterval(t); tick(); t = setInterval(tick, 1000); }
        window.mpResend = function () {
            if (link.classList.contains('is-disabled')) return;
            resendOtp();
            boxes.forEach(function (b) { b.value = ''; });
            sync();
            boxes[0].focus();
            startTimer();
        };
        startTimer();
    })();
</script>
</body>
</html>
