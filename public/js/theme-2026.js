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

    // Reveal-on-scroll for blocks marked with [data-reveal].
    var items = document.querySelectorAll('[data-reveal]');
    if (!items.length) return;
    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        items.forEach(function (el) { el.classList.add('is-visible'); });
        return;
    }
    root.classList.add('mp-reveal-ready');
    var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                io.unobserve(entry.target);
            }
        });
    }, {rootMargin: '0px 0px -8% 0px', threshold: 0.05});
    items.forEach(function (el) { io.observe(el); });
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

// Discount countdowns on product cards (part/product-card.blade.php).
(function () {
    var els = document.querySelectorAll('.discount-countdown');
    if (!els.length) return;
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
    tick();
    setInterval(tick, 1000);
})();
