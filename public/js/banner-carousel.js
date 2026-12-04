(function () {
    document.querySelectorAll('[data-carousel]').forEach(init);

    function init(root) {
        var track  = root.querySelector('.bc-track');
        var slides = Array.prototype.slice.call(track.children);
        var dots   = root.querySelectorAll('.bc-dot');
        var prev   = root.querySelector('[data-prev]');
        var next   = root.querySelector('[data-next]');
        var toggle = root.querySelector('[data-toggle]');
        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
        var interval = parseInt(root.dataset.interval, 10) || 5000;

        var index = 0, timer = null;
        var userPaused = reduce.matches;   // yang minta animasi minimal: tidak geser otomatis
        var hoverPaused = false;

        // posisi scroll supaya slide berada di tengah
        function target(slide) {
            return slide.offsetLeft - (track.clientWidth - slide.clientWidth) / 2;
        }

        function goTo(i, smooth) {
            index = (i + slides.length) % slides.length;
            track.scrollTo({
                left: target(slides[index]),
                behavior: (smooth === false || reduce.matches) ? 'auto' : 'smooth'
            });
        }

        function nearest() {
            var best = 0, min = Infinity;
            slides.forEach(function (s, i) {
                var d = Math.abs(target(s) - track.scrollLeft);
                if (d < min) { min = d; best = i; }
            });
            return best;
        }

        function mark() {
            index = nearest();
            dots.forEach(function (d, i) {
                d.setAttribute('aria-current', i === index ? 'true' : 'false');
            });
        }

        var raf;
        track.addEventListener('scroll', function () {
            cancelAnimationFrame(raf);
            raf = requestAnimationFrame(mark);
        }, { passive: true });

        dots.forEach(function (d, i) { d.addEventListener('click', function () { goTo(i); }); });
        if (prev) prev.addEventListener('click', function () { goTo(index - 1); });
        if (next) next.addEventListener('click', function () { goTo(index + 1); });

        function stop() { clearInterval(timer); timer = null; }
        function play() {
            stop();
            if (userPaused || hoverPaused || slides.length < 2) return;
            timer = setInterval(function () { goTo(index + 1); }, interval);
        }

        if (toggle) {
            toggle.setAttribute('aria-pressed', userPaused ? 'true' : 'false');
            toggle.addEventListener('click', function () {
                userPaused = !userPaused;
                toggle.setAttribute('aria-pressed', userPaused ? 'true' : 'false');
                toggle.setAttribute('aria-label', userPaused ? 'Lanjutkan geser otomatis' : 'Jeda geser otomatis');
                play();
            });
        }

        // jeda saat disentuh, di-hover, atau difokus
        ['mouseenter', 'focusin', 'touchstart'].forEach(function (e) {
            root.addEventListener(e, function () { hoverPaused = true; stop(); }, { passive: true });
        });
        ['mouseleave', 'focusout', 'touchend'].forEach(function (e) {
            root.addEventListener(e, function () { hoverPaused = false; play(); }, { passive: true });
        });

        document.addEventListener('visibilitychange', function () { document.hidden ? stop() : play(); });
        window.addEventListener('resize', function () { goTo(index, false); });

        mark();
        play();
    }
})();