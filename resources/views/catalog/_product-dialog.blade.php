<dialog id="product-dialog" class="pd" aria-labelledby="pd-name">
    <form method="dialog">
        <button class="pd-close" aria-label="Tutup">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
    </form>

    <div class="pd-body">
        <div class="pd-img"><img id="pd-img" src="" alt=""></div>

        <div class="pd-info">
            <h2 id="pd-name" class="pd-name"></h2>
            <p id="pd-meta" class="pd-meta"></p>
            <p id="pd-price" class="pd-price"></p>

            <fieldset class="chips">
                <legend>Pilih satuan</legend>
                <label class="chip"><input type="radio" name="unit" value="500"><span>500 g</span></label>
                <label class="chip"><input type="radio" name="unit" value="1000"><span>1 kg</span></label>
                <label class="chip"><input type="radio" name="unit" value="peti"><span>Peti</span></label>
            </fieldset>
            <p class="pd-hint">Satuan yang dicoret melebihi sisa stok.</p>

            <div class="qty">
                <span class="qty-label">Jumlah</span>
                <button type="button" id="pd-minus" class="qty-btn" aria-label="Kurangi">−</button>
                <output id="pd-qty" class="qty-val" aria-live="polite">1</output>
                <button type="button" id="pd-plus" class="qty-btn" aria-label="Tambah">+</button>
            </div>
            <p id="pd-stock" class="pd-stock"></p>

            <div class="pd-foot">
                <div>
                    <div class="pd-sub-label">Subtotal</div>
                    <div id="pd-sub" class="pd-sub"></div>
                </div>
                <button type="button" id="pd-add" class="pd-add">Tambah ke keranjang</button>
            </div>
        </div>
    </div>
</dialog>