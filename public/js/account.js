(function () {
    var MAX = 2 * 1024 * 1024;
    var OK = ['image/jpeg', 'image/png', 'image/webp'];

    var file = document.getElementById('avatar-file');
    var msg = document.getElementById('avatar-msg');
    var rm = document.getElementById('avatar-remove');
    var flag = document.getElementById('remove-avatar');
    var avatars = document.querySelectorAll('[data-avatar]');
    var hint = msg ? msg.textContent : '';
    var url = null;

    // tampilkan foto (atau inisial kalau src kosong) di semua lingkaran foto
    function show(src) {
        avatars.forEach(function (a) {
            var img = a.querySelector('img');
            if (src) { img.src = src; a.classList.add('has-img'); }
            else { img.removeAttribute('src'); a.classList.remove('has-img'); }
        });
        rm.disabled = !src;
    }

    if (file) {
        rm.disabled = !avatars[0].classList.contains('has-img');

        file.addEventListener('change', function () {
            var f = file.files[0];
            if (!f) return;
            if (OK.indexOf(f.type) === -1) { msg.textContent = 'Format harus JPG, PNG, atau WebP.'; file.value = ''; return; }
            if (f.size > MAX) { msg.textContent = 'Ukuran foto maksimal 2 MB.'; file.value = ''; return; }
            if (url) URL.revokeObjectURL(url);
            url = URL.createObjectURL(f);
            show(url);
            flag.value = '0';
            msg.textContent = hint;
        });

        rm.addEventListener('click', function () {
            file.value = '';
            show(null);
            flag.value = '1';
            msg.textContent = 'Foto akan dihapus setelah kamu menekan Simpan perubahan.';
        });
    }

    // tombol "Ubah email" / "Ubah nomor": buka kolom isian, klik lagi untuk batal
    document.querySelectorAll('[data-edit]').forEach(function (btn) {
        var input = document.getElementById(btn.dataset.edit);
        var original = input.defaultValue;
        var label = btn.dataset.label;

        if (!input.hasAttribute('readonly')) btn.textContent = 'Batal';

        btn.addEventListener('click', function () {
            if (!input.hasAttribute('readonly')) {
                input.value = original;
                input.setAttribute('readonly', '');
                btn.textContent = label;
            } else {
                input.removeAttribute('readonly');
                input.focus();
                btn.textContent = 'Batal';
            }
        });
    });

    // pop up kata sandi
    var dlg = document.getElementById('pw-dialog');
    if (dlg && typeof dlg.showModal === 'function') {
        document.getElementById('pw-open').addEventListener('click', function () { dlg.showModal(); });
        dlg.querySelector('[data-close]').addEventListener('click', function () { dlg.close(); });
        dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });
        if (dlg.dataset.open === '1') dlg.showModal();   // buka lagi kalau ada error validasi
    }
})();