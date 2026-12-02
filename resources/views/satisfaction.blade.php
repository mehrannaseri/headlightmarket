<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    {!! \App\Libraries\Seo::metaTag('Home') !!}
    <meta name="robots" content="noindex, follow">
    @include('part.head')
    <link rel="stylesheet" href="{{asset('css/satisfaction-2026.css?v=hl1')}}">
</head>
<body class="mp-poll-page">
@include('part.header')

<main class="mp-poll">
    <section class="mp-poll__hero">
        <span class="mp-poll__hero-icon"><i class="fas fa-gift"></i></span>
        <div>
            <h1>نظرت درباره خریدت چی بود؟</h1>
            <p>با ثبت نظرت در مورد خرید از {{config('setting.brand.name')}}، هم برای خرید بعدیت پیش ما تخفیف داری، هم به بقیه کمک کن خرید بهتری داشته باشن</p>
        </div>
        <span class="mp-poll__badge"><b>۵٪</b> تخفیف خرید بعدی</span>
    </section>

    <div class="mp-poll__list">
        @foreach($order->cart->items as $item)
            <article class="mp-poll-item" data-item="{{$item->id}}">
                <header class="mp-poll-item__head">
                    <span class="mp-pay-items__img mp-poll-item__img">
                        <img src="{{\App\Libraries\Helper::image(@$item->product->file->data->url)}}" alt="{{optional($item->product)->name}}">
                    </span>
                    <div>
                        <small>محصول {{$loop->iteration}} از {{$loop->count}}</small>
                        <h2>{{optional($item->product)->name}}</h2>
                    </div>
                </header>

                <div class="mp-poll-q">
                    <p class="mp-poll-q__label"><span>۱</span>چند درصد از کیفیت این محصول راضی هستی؟</p>
                    <div class="mp-rate" role="radiogroup" aria-label="درصد رضایت">
                        <div class="mp-rate__face" aria-hidden="true"><span class="mp-rate__emoji">🤔</span><b class="mp-rate__value">-</b></div>
                        <div class="mp-rate__scale">
                            @for($p = 10; $p <= 100; $p += 10)
                                <button type="button" class="mp-rate__step" data-value="{{$p}}" role="radio" aria-checked="false" aria-label="{{$p}} درصد">{{$p}}</button>
                            @endfor
                        </div>
                        <div class="mp-rate__legend"><span>اصلا راضی نیستم</span><span>کاملا راضی‌ام</span></div>
                    </div>
                </div>

                <div class="mp-poll-q">
                    <p class="mp-poll-q__label"><span>۲</span>این محصولو به دیگران پیشنهاد میدی که بخرن؟</p>
                    <div class="mp-suggest" role="radiogroup" aria-label="پیشنهاد خرید">
                        <button type="button" class="mp-suggest__btn mp-suggest__btn--yes" data-value="1" role="radio" aria-checked="false"><i class="fas fa-thumbs-up"></i>پیشنهاد می‌کنم</button>
                        <button type="button" class="mp-suggest__btn mp-suggest__btn--no" data-value="0" role="radio" aria-checked="false"><i class="fas fa-thumbs-down"></i>پیشنهاد نمی‌کنم</button>
                    </div>
                </div>

                <div class="mp-poll-q">
                    <label class="mp-poll-q__label" for="description{{$item->id}}"><span>۳</span>توضیحات <small>(اگه نظر، پیشنهاد یا انتقادی داری خوشحال میشیم بهمون بگی)</small></label>
                    <textarea class="form-control mp-poll-q__text" id="description{{$item->id}}" rows="3" placeholder="تجربه‌ات از این محصول رو بنویس…"></textarea>
                </div>
            </article>
        @endforeach
    </div>

    <div class="mp-poll__submit">
        <p><i class="fas fa-info-circle"></i>بعد از ثبت نظر، تخفیف ۵ درصدی برای خرید بعدیت فعال میشه.</p>
        <button class="mp-btn" id="btnSave" onclick="saveComment()"><i class="fas fa-paper-plane"></i>ثبت نظر</button>
    </div>
</main>

@include('part.footer')
<script>
    var url = '{{asset('')}}';
    var slug = @json($slug);
    var items = @json($order->cart->items->map(function($i){ return ['id' => $i->id]; })->values());
</script>
<script src="{{asset('js/sweetalert.js')}}"></script>
<script>
    var satisfactionPercent = {};
    var buySuggest = {};
    var description = {};

    var faces = [[0, '😞'], [30, '😕'], [50, '😐'], [70, '🙂'], [90, '😍']];
    function faceFor(p) { var f = '🤔'; faces.forEach(function (x) { if (p >= x[0]) f = x[1]; }); return f; }

    document.querySelectorAll('.mp-poll-item').forEach(function (card) {
        var id = card.getAttribute('data-item');
        satisfactionPercent[id] = null;
        buySuggest[id] = null;

        // satisfaction scale (10..100)
        var steps = card.querySelectorAll('.mp-rate__step');
        var rate = card.querySelector('.mp-rate');
        steps.forEach(function (step) {
            step.addEventListener('click', function () {
                var value = parseInt(step.getAttribute('data-value'), 10);
                satisfactionPercent[id] = value;
                steps.forEach(function (s) {
                    var v = parseInt(s.getAttribute('data-value'), 10);
                    s.classList.toggle('is-on', v <= value);
                    s.setAttribute('aria-checked', v === value ? 'true' : 'false');
                });
                rate.setAttribute('data-level', value >= 80 ? 'high' : (value >= 40 ? 'mid' : 'low'));
                card.querySelector('.mp-rate__value').textContent = value + '%';
                card.querySelector('.mp-rate__emoji').textContent = faceFor(value);
                card.classList.remove('is-missing');
            });
        });

        // recommend yes / no (click again to clear = "not sure")
        var btns = card.querySelectorAll('.mp-suggest__btn');
        btns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var value = parseInt(btn.getAttribute('data-value'), 10);
                var off = buySuggest[id] === value;
                buySuggest[id] = off ? null : value;
                btns.forEach(function (b) {
                    var on = !off && b === btn;
                    b.classList.toggle('is-on', on);
                    b.setAttribute('aria-checked', on ? 'true' : 'false');
                });
            });
        });
    });

    function saveComment(){
        // the satisfaction score is the core answer; ask for it before sending
        var missing = null;
        document.querySelectorAll('.mp-poll-item').forEach(function (card) {
            if (satisfactionPercent[card.getAttribute('data-item')] === null) {
                card.classList.add('is-missing');
                if (!missing) missing = card;
            }
        });
        if (missing) {
            missing.scrollIntoView({behavior: 'smooth', block: 'center'});
            return;
        }

        items.forEach(function (item) {
            description[item.id] = document.getElementById('description'+item.id).value;
        });
        document.getElementById('btnSave').disabled = true;
        Swal.showLoading();

        $.ajax({
            url: url+'s/'+slug,
            data: {
                'satisfaction_percentage' : satisfactionPercent,
                'buy_suggest': buySuggest,
                'description': description
            },
            type : 'POST',
            success: function(result){
                Swal.close();
                Swal.fire({
                    icon: "success",
                    title: "نظرت ثبت شد  👍",
                    text: "تخفیف 5 درصدی توی خرید بعدی برات درنظر گرفتیم",
                    confirmButtonText: "باشه",
                    confirmButtonColor: "#5b3df5"
                }).then(function() {
                    window.location = url;
                });
            },
            error: function(result){
                document.getElementById('btnSave').disabled = false;
                Swal.close();
                $.notify(
                    "خطایی توی ثبت نظرت رخ داد! دوباره تلاش کن",
                    "danger",
                    { position:"right" }
                );
            }
        });
    }
</script>
</body>
</html>
