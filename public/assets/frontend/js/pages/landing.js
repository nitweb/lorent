(function () {
    'use strict';

    document.body.classList.add('js-on');

    /* ---------- scroll reveal ---------- */
    var reveals = document.querySelectorAll('.lp-reveal');

    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-in');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

        reveals.forEach(function (node) { io.observe(node); });
    } else {
        reveals.forEach(function (node) { node.classList.add('is-in'); });
    }

    /* ---------- faq: one open at a time ---------- */
    var faqItems = document.querySelectorAll('.lp-faq__item');

    faqItems.forEach(function (item) {
        item.addEventListener('toggle', function () {
            if (!item.open) return;
            faqItems.forEach(function (other) { if (other !== item) other.open = false; });
        });
    });

    /* ---------- sticky order bar (mobile) ---------- */
    var sticky = document.getElementById('lp-sticky');
    var hero = document.querySelector('.lp-hero');
    var orderSection = document.getElementById('order');

    if (sticky && hero && orderSection && 'IntersectionObserver' in window) {
        var heroGone = false, orderSeen = false;
        var toggle = function () { sticky.classList.toggle('is-on', heroGone && !orderSeen); };

        new IntersectionObserver(function (entries) { heroGone = !entries[0].isIntersecting; toggle(); }).observe(hero);
        new IntersectionObserver(function (entries) { orderSeen = entries[0].isIntersecting; toggle(); }, { threshold: 0.05 }).observe(orderSection);
    }

    /* ---------- lightbox (certificate = single, reviews = gallery) ---------- */
    var box = document.getElementById('lp-lightbox');

    if (box) {
        var boxImg = box.querySelector('img');
        var boxPrev = box.querySelector('.lp-lightbox__nav--prev');
        var boxNext = box.querySelector('.lp-lightbox__nav--next');
        var boxCount = box.querySelector('.lp-lightbox__count');
        var lastFocus = null;
        var gallery = [];
        var current = 0;

        var show = function (index) {
            current = (index + gallery.length) % gallery.length;
            boxImg.classList.remove('is-in');
            boxImg.src = gallery[current];
            boxCount.textContent = gallery.length > 1 ? (current + 1) + ' / ' + gallery.length : '';
            void boxImg.offsetWidth;
            boxImg.classList.add('is-in');
        };

        var openBox = function (trigger) {
            var group = trigger.dataset.gallery;

            gallery = group
                ? Array.prototype.map.call(document.querySelectorAll('[data-gallery="' + group + '"]:not(.is-clone)'), function (node) { return node.dataset.lightbox; })
                : [trigger.dataset.lightbox];

            var start = gallery.indexOf(trigger.dataset.lightbox);

            lastFocus = trigger;
            box.classList.toggle('is-single', gallery.length < 2);
            show(start < 0 ? 0 : start);
            box.hidden = false;
            document.body.classList.add('lp-lock');
            box.querySelector('.lp-lightbox__close').focus();
        };

        var closeBox = function () {
            box.hidden = true;
            boxImg.src = '';
            document.body.classList.remove('lp-lock');
            if (lastFocus) lastFocus.focus();
        };

        document.addEventListener('click', function (e) {
            var trigger = e.target.closest('[data-lightbox]');

            if (trigger && !(trigger.closest('.lp-slider__track') && trigger.closest('.lp-slider__track').dataset.moved === '1')) {
                openBox(trigger);
                return;
            }

            if (box.hidden) return;

            if (e.target.closest('.lp-lightbox__nav--prev')) show(current - 1);
            else if (e.target.closest('.lp-lightbox__nav--next')) show(current + 1);
            else if (e.target === box || e.target.closest('.lp-lightbox__close')) closeBox();
        });

        document.addEventListener('keydown', function (e) {
            if (box.hidden) return;
            if (e.key === 'Escape') closeBox();
            if (e.key === 'ArrowLeft' && gallery.length > 1) show(current - 1);
            if (e.key === 'ArrowRight' && gallery.length > 1) show(current + 1);
        });

        var touchX = null;

        box.addEventListener('touchstart', function (e) { touchX = e.changedTouches[0].clientX; }, { passive: true });
        box.addEventListener('touchend', function (e) {
            if (touchX === null || gallery.length < 2) return;
            var delta = e.changedTouches[0].clientX - touchX;
            touchX = null;
            if (Math.abs(delta) > 50) show(delta > 0 ? current - 1 : current + 1);
        }, { passive: true });
    }

    /* ---------- review slider (infinite + auto) ---------- */
    var slider = document.getElementById('lp-slider');

    if (slider) {
        var track = slider.querySelector('.lp-slider__track');
        var prev = slider.querySelector('.lp-slider__nav--prev');
        var next = slider.querySelector('.lp-slider__nav--next');
        var dots = slider.querySelector('.lp-slider__dots');
        var originals = Array.prototype.slice.call(track.querySelectorAll('.lp-review'));
        var count = originals.length;
        var infinite = false;
        var timer = null;
        var settleTimer = null;
        var resumeTimer = null;

        var step = function () {
            var gap = parseFloat(getComputedStyle(track).columnGap) || 16;
            return originals[0].offsetWidth + gap;
        };

        var setup = function () {
            track.querySelectorAll('.is-clone').forEach(function (node) { node.remove(); });

            infinite = count * step() > track.clientWidth + 4;

            if (infinite) {
                var make = function (node) {
                    var clone = node.cloneNode(true);
                    clone.classList.add('is-clone');
                    clone.setAttribute('aria-hidden', 'true');
                    clone.tabIndex = -1;
                    return clone;
                };

                originals.slice().reverse().forEach(function (node) { track.insertBefore(make(node), track.firstChild); });
                originals.forEach(function (node) { track.appendChild(make(node)); });
                jump(count * step());
            }

            dots.innerHTML = '';

            for (var i = 0; i < count && infinite; i++) {
                var dot = document.createElement('button');
                dot.type = 'button';
                dot.setAttribute('aria-label', 'Go to slide ' + (i + 1));
                dot.dataset.i = i;
                dots.appendChild(dot);
            }

            prev.hidden = next.hidden = !infinite;
            sync();
        };

        var jump = function (left) {
            track.style.scrollBehavior = 'auto';
            track.style.scrollSnapType = 'none';
            track.scrollLeft = left;
            track.style.scrollBehavior = '';
            track.style.scrollSnapType = '';
        };

        var sync = function () {
            if (!infinite) return;
            var index = ((Math.round(track.scrollLeft / step()) % count) + count) % count;
            dots.querySelectorAll('button').forEach(function (dot, i) {
                dot.classList.toggle('is-on', i === index);
            });
        };

        var settle = function () {
            if (!infinite) return;
            var set = count * step();

            if (track.scrollLeft < set - 2) jump(track.scrollLeft + set);
            else if (track.scrollLeft >= set * 2 - 2) jump(track.scrollLeft - set);
        };

        var move = function (direction) {
            track.scrollBy({ left: direction * step(), behavior: 'smooth' });
        };

        var play = function () {
            stop();
            if (!infinite || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            timer = setInterval(function () { move(1); }, 3200);
        };

        var stop = function () {
            clearInterval(timer);
            clearTimeout(resumeTimer);
            timer = null;
        };

        prev.addEventListener('click', function () { move(-1); });
        next.addEventListener('click', function () { move(1); });

        dots.addEventListener('click', function (e) {
            var dot = e.target.closest('button');
            if (!dot) return;
            var set = count * step();
            var base = Math.floor(track.scrollLeft / set) * set;
            track.scrollTo({ left: base + parseInt(dot.dataset.i, 10) * step(), behavior: 'smooth' });
        });

        track.addEventListener('scroll', function () {
            window.requestAnimationFrame(sync);
            clearTimeout(settleTimer);
            settleTimer = setTimeout(settle, 120);
        }, { passive: true });

        window.addEventListener('resize', function () { setup(); play(); });

        /* mouse drag */
        var down = false, startX = 0, startLeft = 0;

        track.addEventListener('mousedown', function (e) {
            down = true;
            startX = e.pageX;
            startLeft = track.scrollLeft;
            track.dataset.moved = '0';
        });

        window.addEventListener('mousemove', function (e) {
            if (!down) return;
            var delta = e.pageX - startX;
            if (Math.abs(delta) > 5) {
                track.dataset.moved = '1';
                track.classList.add('is-drag');
            }
            track.scrollLeft = startLeft - delta;
        });

        window.addEventListener('mouseup', function () {
            if (!down) return;
            down = false;
            track.classList.remove('is-drag');
            setTimeout(function () { track.dataset.moved = '0'; }, 0);
        });

        track.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowRight') { e.preventDefault(); move(1); }
            if (e.key === 'ArrowLeft') { e.preventDefault(); move(-1); }
        });

        slider.addEventListener('mouseenter', stop);
        slider.addEventListener('mouseleave', play);
        slider.addEventListener('touchstart', stop, { passive: true });
        slider.addEventListener('touchend', function () { resumeTimer = setTimeout(play, 2500); }, { passive: true });
        document.addEventListener('visibilitychange', function () { document.hidden ? stop() : play(); });

        window.addEventListener('load', function () { setup(); play(); });
        setup();
        play();
    }

    /* ---------- order form ---------- */
    var form = document.getElementById('lp-order');
    if (!form) return;

    var price = parseFloat(form.dataset.price) || 0;
    var fees = { inside: parseFloat(form.dataset.inside) || 0, outside: parseFloat(form.dataset.outside) || 0 };
    var qty = document.getElementById('lp-quantity');

    function money(n) {
        return '৳' + Math.round(n).toLocaleString('en-US');
    }

    function refresh() {
        var zone = form.querySelector('input[name="zone"]:checked');
        var fee = fees[zone && zone.value === 'outside_dhaka' ? 'outside' : 'inside'];
        var subtotal = price * (parseInt(qty.value, 10) || 1);

        document.getElementById('sum-subtotal').textContent = money(subtotal);
        document.getElementById('sum-delivery').textContent = money(fee);
        document.getElementById('sum-total').textContent = money(subtotal + fee);
        document.getElementById('btn-total').textContent = money(subtotal + fee);
    }

    form.querySelectorAll('[data-qty]').forEach(function (button) {
        button.addEventListener('click', function () {
            var next = (parseInt(qty.value, 10) || 1) + parseInt(button.dataset.qty, 10);
            qty.value = Math.min(20, Math.max(1, next));
            refresh();
        });
    });

    form.querySelectorAll('input[name="zone"]').forEach(function (radio) {
        radio.addEventListener('change', refresh);
    });

    form.addEventListener('submit', function () {
        var button = document.getElementById('lp-submit');
        button.disabled = true;
        button.classList.add('is-busy');
    });

    refresh();

    if (form.querySelector('.lp-err')) {
        form.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
})();
