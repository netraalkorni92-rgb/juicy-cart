(function () {
    var dlg = document.getElementById('product-dialog');
    if (!dlg || typeof dlg.showModal !== 'function') return;

    var $ = function (id) { return document.getElementById(id); };
    var el = {
        img: $('pd-img'), name: $('pd-name'), meta: $('pd-meta'), price: $('pd-price'),
        stock: $('pd-stock'), qty: $('pd-qty'), minus: $('pd-minus'), plus: $('pd-plus'),
        sub: $('pd-sub'), add: $('pd-add'), toast: $('toast')
    };
    var chips = [].slice.call(dlg.querySelectorAll('input[name="unit"]'));
    var p = null, qty = 1, toastTimer;

    function rp(n) { return 'Rp' + Math.round(n).toLocaleString('id-ID'); }
    function kg(g) { return g >= 1000 ? (g / 1000).toLocaleString('id-ID') + ' kg' : g + ' g'; }
    function label(v) { return v === 'peti' ? 'peti' : kg(+v); }

    // berat satu satuan dalam gram (null = berat per peti belum ditentukan)
    function grams(v) {
        if (v === 'peti') return p.kg_per_peti ? p.kg_per_peti * 1000 : null;
        return +v;
    }
    // harga satu satuan (null = harga belum ditentukan)
    function price(v) {
        if (v === 'peti') return p.price_peti || null;
        if (!p.price_peti || !p.kg_per_peti) return null;
        return p.price_peti / p.kg_per_peti * (+v / 1000);
    }
    function canBuy(v) {
        var g = grams(v);
        return p.stock_g == null || g == null || g <= p.stock_g;
    }
    function maxQty(v) {
        var g = grams(v);
        return (p.stock_g == null || g == null) ? 99 : Math.floor(p.stock_g / g);
    }
    function selected() {
        return chips.filter(function (c) { return c.checked; })[0];
    }

    // satuan yang melebihi sisa stok dinonaktifkan
    function syncChips() {
        chips.forEach(function (c) { c.disabled = !canBuy(c.value); });
        var u = selected();
        if (!u || u.disabled) {
            var first = chips.filter(function (c) { return !c.disabled; })[0];
            if (first) first.checked = true;
        }
    }

    function render() {
        var v = selected().value;
        var max = maxQty(v);
        qty = Math.max(1, Math.min(qty, max));
        var unitPrice = price(v);

        el.price.textContent = (unitPrice == null ? '[HARGA]' : rp(unitPrice)) + ' / ' + label(v);
        el.qty.textContent = qty;
        el.minus.disabled = qty <= 1;
        el.plus.disabled = qty >= max;
        el.sub.textContent = unitPrice == null ? '[TOTAL]' : rp(unitPrice * qty);
        el.stock.textContent = p.stock_g == null ? 'Stok: [SISA STOK]' : 'Stok tersisa: ' + kg(p.stock_g);
    }

    function open(data) {
        p = data;
        qty = 1;
        el.img.src = p.image_url;
        el.img.alt = p.name;
        el.name.textContent = p.name;
        el.meta.textContent = '1 peti = ' + (p.kg_per_peti ? kg(p.kg_per_peti * 1000) : '[BERAT] kg');
        chips.forEach(function (c) { c.checked = (c.value === '1000'); });
        syncChips();
        render();
        dlg.showModal();
    }

    function showToast(text) {
        el.toast.textContent = text;
        el.toast.classList.add('is-on');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () { el.toast.classList.remove('is-on'); }, 2600);
    }

    // buka pop up dari tombol "Pilih" di kartu
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-open]');
        if (btn) open(JSON.parse(btn.dataset.product));
    });

    chips.forEach(function (c) { c.addEventListener('change', render); });
    el.minus.addEventListener('click', function () { qty--; render(); });
    el.plus.addEventListener('click', function () { qty++; render(); });

    // klik area gelap di luar pop up = tutup
    dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });

    el.add.addEventListener('click', function () {
        var v = selected().value;
        // Event ini nanti ditangkap oleh keranjang (langkah berikutnya)
        document.dispatchEvent(new CustomEvent('cart:add', {
            detail: { slug: p.slug, unit: v, qty: qty }
        }));
        dlg.close();
        showToast(p.name + ' ditambahkan: ' + qty + ' × ' + label(v));
    });
})();