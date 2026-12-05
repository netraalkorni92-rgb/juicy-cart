<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
     private function product(string $slug): ?array
    {
        return collect(config('products'))->firstWhere('slug', $slug);
    }

    // berat satu satuan dalam gram (null = berat per peti belum ditentukan)
    private function grams(array $p, string $unit): ?int
    {
        if ($unit === 'peti') {
            return $p['kg_per_peti'] ? (int) ($p['kg_per_peti'] * 1000) : null;
        }
        return (int) $unit;
    }

    // harga satu satuan (null = harga belum ditentukan)
    private function unitPrice(array $p, string $unit): ?float
    {
        if ($unit === 'peti') {
            return $p['price_peti'] ? (float) $p['price_peti'] : null;
        }
        if (!$p['price_peti'] || !$p['kg_per_peti']) {
            return null;
        }
        return $p['price_peti'] / $p['kg_per_peti'] * ((int) $unit / 1000);
    }

    // jumlah maksimal yang bisa dibeli sesuai sisa stok
    private function maxQty(array $p, string $unit): int
    {
        $g = $this->grams($p, $unit);
        if ($p['stock_g'] === null || $g === null) {
            return 99;
        }
        return intdiv($p['stock_g'], $g);
    }

    private function unitLabel(array $p, string $unit): string
    {
        if ($unit === 'peti') {
            return 'Peti' . ($p['kg_per_peti'] ? " ({$p['kg_per_peti']} kg)" : '');
        }
        return $unit === '1000' ? '1 kg' : '500 g';
    }

    private function lines(): array
    {
        $lines = [];
        foreach (session('cart', []) as $key => $row) {
            $p = $this->product($row['slug']);
            if (!$p) {
                continue;
            }
            $price = $this->unitPrice($p, $row['unit']);
            $max   = $this->maxQty($p, $row['unit']);

            $lines[] = [
                'key'        => $key,
                'name'       => $p['name'],
                'image'      => $p['image'],
                'unit_label' => $this->unitLabel($p, $row['unit']),
                'unit_price' => $price,
                'qty'        => $row['qty'],
                'max'        => $max,
                'over'       => $row['qty'] > $max,   // stok sudah tidak cukup
                'total'      => $price === null ? null : round($price * $row['qty']),
            ];
        }
        return $lines;
    }

    public function index()
    {
        $lines    = $this->lines();
        $known    = collect($lines)->every(fn ($l) => $l['total'] !== null);
        $subtotal = collect($lines)->sum('total');
        $blocked  = collect($lines)->contains('over', true);

        return view('cart.index', compact('lines', 'known', 'subtotal', 'blocked'));
    }

    // dipanggil dari pop up katalog (fetch JSON)
    public function store(Request $request)
    {
        $data = $request->validate([
            'slug' => ['required', 'string'],
            'unit' => ['required', 'in:500,1000,peti'],
            'qty'  => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $p = $this->product($data['slug']);
        if (!$p) {
            return response()->json(['message' => 'Produk tidak ditemukan.'], 404);
        }

        $max = $this->maxQty($p, $data['unit']);
        if ($max < 1) {
            return response()->json(['message' => 'Stok tidak cukup untuk satuan ini.'], 422);
        }

        $key  = $data['slug'] . '_' . $data['unit'];
        $cart = session('cart', []);
        $qty  = min(($cart[$key]['qty'] ?? 0) + $data['qty'], $max);   // tidak boleh melebihi stok

        $cart[$key] = ['slug' => $data['slug'], 'unit' => $data['unit'], 'qty' => $qty];
        session(['cart' => $cart]);

        return response()->json([
            'message' => $p['name'] . ' masuk keranjang.',
            'count'   => collect($cart)->sum('qty'),
        ]);
    }

    public function update(Request $request, string $key)
    {
        $request->validate(['qty' => ['required', 'integer', 'min:1', 'max:99']]);

        $cart = session('cart', []);
        if (isset($cart[$key])) {
            $p   = $this->product($cart[$key]['slug']);
            $max = $p ? $this->maxQty($p, $cart[$key]['unit']) : 1;
            $cart[$key]['qty'] = max(1, min((int) $request->qty, max($max, 1)));
            session(['cart' => $cart]);
        }

        return redirect()->route('keranjang');
    }

    public function destroy(string $key)
    {
        $cart = session('cart', []);
        unset($cart[$key]);
        session(['cart' => $cart]);

        return redirect()->route('keranjang')->with('status', 'Barang dihapus dari keranjang.');
    }
}
