/* Moboplus product gallery: in-place hover zoom + full-screen viewer (Swiper) */
(function () {
    var root = document.getElementById('mpGallery');
    if (!root || typeof Swiper === 'undefined') return;

    var stage = root.querySelector('.mp-gallery__stage');
    var thumbs = Array.prototype.slice.call(root.querySelectorAll('.mp-gallery__thumbs .mp-gallery__thumb'));
    var current = root.querySelector('.mp-gallery__current');
    var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    if (finePointer) root.classList.add('has-hover-zoom');

    // ---- main slider ----
    var main = new Swiper(root.querySelector('.mp-gallery__main'), {
        rtl: true,
        speed: 350,
        spaceBetween: 12,
        // on desktop the mouse is used for zooming, so no drag-to-slide there
        allowTouchMove: !finePointer,
        on: {
            slideChange: function (sw) {
                thumbs.forEach(function (t, i) { t.classList.toggle('is-active', i === sw.activeIndex); });
                if (current) current.textContent = sw.activeIndex + 1;
                resetHover();
            }
        }
    });
    thumbs.forEach(function (t, i) {
        t.addEventListener('click', function () { main.slideTo(i); });
        if (finePointer) t.addEventListener('mouseenter', function () { main.slideTo(i); });
    });

    // ---- desktop: zoom inside the frame, following the cursor ----
    var ZOOM = 2.4;
    function activeImg() {
        var slide = main.slides[main.activeIndex];
        return slide ? slide.querySelector('img') : null;
    }
    function resetHover() {
        root.querySelectorAll('.mp-gallery__frame img').forEach(function (img) { img.style.transform = ''; });
        stage.classList.remove('is-zooming');
    }
    if (finePointer) {
        stage.addEventListener('mousemove', function (e) {
            var img = activeImg();
            if (!img) return;
            var r = img.parentNode.getBoundingClientRect();
            var x = Math.min(Math.max((e.clientX - r.left) / r.width, 0), 1) * 100;
            var y = Math.min(Math.max((e.clientY - r.top) / r.height, 0), 1) * 100;
            img.style.transformOrigin = x + '% ' + y + '%';
            img.style.transform = 'scale(' + ZOOM + ')';
            stage.classList.add('is-zooming');
        });
        stage.addEventListener('mouseleave', resetHover);
    }

    // ---- full-screen viewer ----
    var box = document.getElementById('mpLightbox');
    if (!box) return;
    document.body.appendChild(box); // escape any transformed/sticky ancestors
    var boxThumbs = Array.prototype.slice.call(box.querySelectorAll('.mp-lightbox__thumbs .mp-gallery__thumb'));
    var boxCurrent = box.querySelector('.mp-lightbox__current');
    var zoomBtn = box.querySelector('.mp-lightbox__zoom');
    var viewer = null;

    function syncBox(i) {
        boxThumbs.forEach(function (t, k) { t.classList.toggle('is-active', k === i); });
        if (boxCurrent) boxCurrent.textContent = i + 1;
        var active = boxThumbs[i];
        if (active && active.scrollIntoView) active.scrollIntoView({block: 'nearest', inline: 'center'});
    }
    function setZoomIcon(zoomed) {
        zoomBtn.innerHTML = zoomed ? '<i class="fas fa-search-minus"></i>' : '<i class="fas fa-search-plus"></i>';
    }

    function open(index) {
        box.classList.add('is-open');
        document.documentElement.classList.add('mp-modal-open');
        if (!viewer) {
            viewer = new Swiper(box.querySelector('.mp-lightbox__swiper'), {
                rtl: true,
                speed: 350,
                initialSlide: index,
                zoom: {maxRatio: 4, toggle: true},
                keyboard: {enabled: true},
                navigation: {
                    nextEl: box.querySelector('.mp-lightbox__next'),
                    prevEl: box.querySelector('.mp-lightbox__prev'),
                    disabledClass: 'is-disabled'
                },
                on: {
                    slideChange: function (sw) { syncBox(sw.activeIndex); setZoomIcon(false); },
                    zoomChange: function (sw, scale) { setZoomIcon(scale > 1); }
                }
            });
        } else {
            viewer.update();
            viewer.slideTo(index, 0);
        }
        syncBox(index);
        box.querySelector('.mp-lightbox__close').focus();
    }
    function close() {
        if (viewer && viewer.zoom) viewer.zoom.out();
        box.classList.remove('is-open');
        document.documentElement.classList.remove('mp-modal-open');
        if (viewer) main.slideTo(viewer.activeIndex);
    }

    root.querySelectorAll('.mp-gallery__frame').forEach(function (frame) {
        frame.addEventListener('click', function () { open(main.activeIndex); });
    });
    var expand = root.querySelector('.mp-gallery__expand');
    if (expand) expand.addEventListener('click', function () { open(main.activeIndex); });

    boxThumbs.forEach(function (t, i) { t.addEventListener('click', function () { viewer && viewer.slideTo(i); }); });
    box.querySelector('.mp-lightbox__close').addEventListener('click', close);
    zoomBtn.addEventListener('click', function () { viewer && viewer.zoom.toggle(); });
    box.addEventListener('click', function (e) {
        // click on the dark backdrop (not the image / controls) closes
        if (e.target.classList.contains('swiper-slide') || e.target === box) close();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && box.classList.contains('is-open')) close();
    });
})();
