(function () {
    var token = document.querySelector('meta[name="csrf-token"]');
    var url = document.querySelector('meta[name="cart-url"]');
    var toast = document.getElementById('toast');
    var timer;

    function say(text) {
        if (!toast) return;
        toast.textContent = text;
        toast.classList.add('is-on');
        clearTimeout(timer);
        timer = setTimeout(function () { toast.classList.remove('is-on'); }, 2600);
    }

    function setCount(n) {
        document.querySelectorAll('[data-cart-count]').forEach(function (b) {
            b.textContent = n;
            b.hidden = n < 1;
            var link = b.closest('a');
            if (link) link.setAttribute('aria-label', 'Keranjang, ' + n + ' barang');
        });
    }

    // dipicu dari pop up pilih satuan di katalog
    document.addEventListener('cart:add', function (e) {
        if (!url || !token) return;

        fetch(url.content, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token.content
            },
            body: JSON.stringify(e.detail)
        })
        .then(function (r) {
            return r.json().then(function (d) { return { ok: r.ok, d: d }; });
        })
        .then(function (res) {
            if (res.ok) {
                setCount(res.d.count);
                say(res.d.message);
            } else {
                say(res.d.message || 'Gagal menambah ke keranjang.');
            }
        })
        .catch(function () { say('Koneksi bermasalah. Coba lagi.'); });
    });
})();