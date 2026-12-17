/* Headlight Theme — presentation-only behaviour */
(function () {
    var root = document.documentElement;
    var header = document.getElementById('mpHeader');

    // Compact header: hide the category bar while scrolling down, show it on scroll up.
    if (header) {
        var lastY = window.pageYOffset;
        var ticking = false;
        window.addEventListener('scroll', function () {
            if (ticking) return;
            ticking = true;
            window.requestAnimationFrame(function () {
                var y = window.pageYOffset;
                var stickTop = parseFloat(getComputedStyle(header).top) || 0;
                header.classList.toggle('is-stuck', header.getBoundingClientRect().top <= stickTop + 0.5 && y > 0);
                if (y > 260 && y > lastY + 4) header.classList.add('is-compact');
                else if (y < lastY - 4 || y < 260) header.classList.remove('is-compact');
                lastY = y;
                ticking = false;
            });
        }, {passive: true});
    }

    // Mirror the megamenu drawer state on <html> so a backdrop can be shown and body scroll locked.
    var wrapper = document.querySelector('.megamenu-wrapper');
    if (wrapper && 'MutationObserver' in window) {
        new MutationObserver(function () {
            var open = wrapper.classList.contains('so-megamenu-active') && window.innerWidth < 992;
            root.classList.toggle('mp-drawer-open', open);
        }).observe(wrapper, {attributes: true, attributeFilter: ['class']});
    }

    // Reveal-on-scroll for blocks marked with [data-reveal]. Blocks already on screen when the page loads (even
    // partly) show right away, without fading; the rest fade in just before they scroll into view.
    var items = document.querySelectorAll('[data-reveal]');
    if (!items.length) return;
    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        items.forEach(function (el) { el.classList.add('is-visible'); });
        return;
    }
    var below = [];
    items.forEach(function (el) {
        if (el.getBoundingClientRect().top < window.innerHeight) el.classList.add('is-visible');
        else below.push(el);
    });
    root.classList.add('mp-reveal-ready');
    var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                io.unobserve(entry.target);
            }
        });
    }, {rootMargin: '0px 0px 10% 0px', threshold: 0});
    below.forEach(function (el) { io.observe(el); });
})();

// Vehicle finder (part/home/finder.blade.php): the brand fills the model list;
// submitting with neither a brand nor a part type chosen does nothing.
(function () {
    document.querySelectorAll('[data-hl-finder]').forEach(function (form) {
        var data = JSON.parse(form.parentNode.querySelector('[data-hl-vehicles]').textContent);
        var brand = form.querySelector('[data-hl-brand]');
        var model = form.querySelector('[data-hl-model]');
        var part = form.querySelector('[data-hl-part]');
        brand.addEventListener('change', function () {
            var found = data.filter(function (item) { return String(item.id) === brand.value; })[0];
            var models = found ? found.models : [];
            model.innerHTML = '';
            model.appendChild(new Option(models.length ? 'همه مدل‌ها' : 'ابتدا برند را انتخاب کنید', ''));
            models.forEach(function (item) { model.appendChild(new Option(item.name, item.id)); });
            model.disabled = !models.length;
        });
        form.addEventListener('submit', function (e) {
            if (!brand.value && !part.value) { e.preventDefault(); brand.focus(); }
        });
    });
})();

// Endless lists: a [data-infinite="key"] box holds part/pagination's next-page link; as it scrolls
// near, that page's [data-infinite-list="key"] items are added to ours and its link replaces this one.
(function () {
    var boxes = document.querySelectorAll('[data-infinite]');
    if (!boxes.length || !('IntersectionObserver' in window) || !window.fetch) return;

    // the next page is either a whole page or the category filter's {list, paginate} json (js/filter.js)
    function read(res, key) {
        if (!res.ok) throw new Error(res.status);
        if (/json/.test(res.headers.get('Content-Type'))) return res.json();
        return res.text().then(function (html) {
            var doc = new DOMParser().parseFromString(html, 'text/html');
            var list = doc.querySelector('[data-infinite-list="' + key + '"]');
            var box = doc.querySelector('[data-infinite="' + key + '"]');
            return {list: list ? list.innerHTML : '', paginate: box ? box.innerHTML : ''};
        });
    }

    function load(box) {
        var link = box.querySelector('a[rel="next"]');
        if (!link || box.classList.contains('is-loading')) return;
        var key = box.getAttribute('data-infinite');
        box.classList.add('is-loading');
        box.classList.remove('is-failed');
        fetch(link.href, {credentials: 'same-origin'})
            .then(function (res) { return read(res, key); })
            .then(function (page) {
                document.querySelector('[data-infinite-list="' + key + '"]').insertAdjacentHTML('beforeend', page.list);
                box.innerHTML = page.paginate.trim();
                box.classList.remove('is-loading');
                document.dispatchEvent(new CustomEvent('mp:list-change'));
            })
            .catch(function () {
                // the link shows again: a click opens the next page itself
                box.classList.remove('is-loading');
                box.classList.add('is-failed');
            });
    }

    var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) { if (entry.isIntersecting) load(entry.target); });
    }, {rootMargin: '0px 0px 800px 0px'});
    // observing again reports where the box is now: a page too short to push it away loads the next one too
    function watch() {
        boxes.forEach(function (box) { io.unobserve(box); io.observe(box); });
    }
    boxes.forEach(function (box) { box.classList.add('is-infinite'); });
    watch();
    document.addEventListener('mp:list-change', watch);
})();

// Discount countdowns on product cards (part/product-card.blade.php).
(function () {
    var els = [], timer = null;
    function pad(n) { return n < 10 ? '0' + n : n; }
    function tick() {
        els.forEach(function (el) {
            var diff = parseInt(el.getAttribute('data-expire'), 10) * 1000 - Date.now();
            if (diff <= 0) { el.style.display = 'none'; return; }
            el.querySelector('.cd-days').textContent = pad(Math.floor(diff / 86400000));
            el.querySelector('.cd-hours').textContent = pad(Math.floor((diff % 86400000) / 3600000));
            el.querySelector('.cd-mins').textContent = pad(Math.floor((diff % 3600000) / 60000));
            el.querySelector('.cd-secs').textContent = pad(Math.floor((diff % 60000) / 1000));
        });
    }
    function start() {
        els = document.querySelectorAll('.discount-countdown');
        if (!els.length) return;
        tick();
        if (!timer) timer = setInterval(tick, 1000);
    }
    start();
    // endless lists and the category filter add cards later
    document.addEventListener('mp:list-change', start);
})();
