<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <title>ورود | ثبت‌نام - {{config('setting.brand.name')}}</title>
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
            <span class="mp-auth__icon"><i class="fas fa-mobile-alt"></i></span>
            <h1 class="mp-auth__title">ورود | ثبت‌نام</h1>
            <p class="mp-auth__subtitle">شماره موبایل خود را وارد کنید تا کد ورود برای شما پیامک شود.</p>

            @if($message != '')
                <div class="mp-auth__notice error_label"><i class="fas fa-info-circle"></i>{{$message}}</div>
            @endif

            <form action="{{asset('login')}}" method="post" class="formlogin login-form" novalidate>
                {{csrf_field()}}
                <label class="mp-auth__label" for="login-mobile">شماره موبایل</label>
                <div class="mp-auth__field {{$errors->has('mobile') ? 'has-error' : ''}}">
                    <i class="fas fa-mobile-alt"></i>
                    <input class="mp-auth__input" id="login-mobile" type="tel" name="mobile" value="{{old('mobile')}}"
                           placeholder="مثلا ۰۹۱۲۳۴۵۶۷۸۹" inputmode="numeric" autocomplete="tel" maxlength="11" dir="ltr" autofocus/>
                </div>
                @if($errors->has('mobile'))
                    <span class="mp-auth__error error_label"><i class="fas fa-exclamation-circle"></i>{{$errors->first('mobile')}}</span>
                @endif
                <button class="mp-btn mp-auth__submit" type="submit"><i class="fas fa-arrow-left"></i>دریافت کد ورود</button>
            </form>
            <p class="mp-auth__terms">ورود شما به معنای پذیرش شرایط و قوانین استفاده از فروشگاه {{config('setting.brand.name')}} است.</p>
        </section>
</main>
@include('part.footer')
<script>
    // Persian/Arabic keyboards type ۰۹۱۲…; send Latin digits to the server
    (function () {
        var input = document.getElementById('login-mobile');
        if (!input) return;
        var fa = '۰۱۲۳۴۵۶۷۸۹', ar = '٠١٢٣٤٥٦٧٨٩';
        input.addEventListener('input', function () {
            var v = input.value.replace(/[۰-۹]/g, function (c) { return fa.indexOf(c); })
                               .replace(/[٠-٩]/g, function (c) { return ar.indexOf(c); })
                               .replace(/[^0-9]/g, '');
            if (v !== input.value) input.value = v;
        });
    })();
</script>
</body>
</html>
