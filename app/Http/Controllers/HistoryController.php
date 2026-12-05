<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class HistoryController extends Controller
{
      private const STATUS = [
        1 => 'Pesanan masuk',
        2 => 'Dikonfirmasi admin',
        3 => 'Dalam perjalanan',
        4 => 'Bongkar muat',
        5 => 'Pesanan selesai',
    ];

    private const SERVICES = ['Ekspres', 'Reguler'];

    public function index(Request $request)
    {
        $q       = mb_substr(trim((string) $request->query('q', '')), 0, 60);
        $status  = (int) $request->query('status', 0);
        $service = (string) $request->query('layanan', '');

        if (!array_key_exists($status, self::STATUS)) {
            $status = 0;
        }
        if (!in_array($service, self::SERVICES, true)) {
            $service = '';
        }

        $products = collect(config('products'));

        // CONTOH: semua pesanan. Setelah login jadi, hanya pesanan milik pelanggan yang sedang masuk.
        $all = collect(config('orders'))
            ->map(fn ($o) => $this->prepare($o, $products))
            ->sortByDesc('placed_ts')
            ->values();

        $rows = $all->filter(function ($o) use ($q, $status, $service) {
            if ($status && $o['status'] !== $status) {
                return false;
            }
            if ($service !== '' && $o['service'] !== $service) {
                return false;
            }
            if ($q !== '') {
                $hay = mb_strtolower($o['number'] . ' ' . $o['barcode'] . ' ' . collect($o['lines'])->pluck('name')->implode(' '));
                if (!str_contains($hay, mb_strtolower($q))) {
                    return false;
                }
            }
            return true;
        })->values();

        return view('history.index', [
            'rows'     => $rows,
            'all'      => $all,
            'q'        => $q,
            'status'   => $status,
            'service'  => $service,
            'statuses' => self::STATUS,
            'services' => self::SERVICES,
        ]);
    }

    private function prepare(array $o, $products): array
    {
        $lines = collect($o['items'])->map(function ($i) use ($products) {
            $p = $products->firstWhere('slug', $i['slug']);

            $unitPrice = null;
            if ($p) {
                if ($i['unit'] === 'peti') {
                    $unitPrice = $p['price_peti'];
                } elseif ($p['price_peti'] && $p['kg_per_peti']) {
                    $unitPrice = $p['price_peti'] / $p['kg_per_peti'] * ((int) $i['unit'] / 1000);
                }
            }

            return [
                'name'  => $p['name'] ?? $i['slug'],
                'unit'  => $i['unit'] === 'peti' ? 'peti' : ($i['unit'] === '1000' ? '1 kg' : '500 g'),
                'qty'   => $i['qty'],
                'total' => $unitPrice === null ? null : round($unitPrice * $i['qty']),
            ];
        });

        $known    = $lines->every(fn ($l) => $l['total'] !== null);
        $subtotal = $lines->sum('total');
        $ongkir   = $o['ongkir'] ?? null;
        $first    = $lines->first();
        $placed   = $o['log'][1] ?? null;

        return $o + [
            'lines'        => $lines->all(),
            'summary'      => $first['name'] . ' (' . $first['unit'] . ') × ' . $first['qty'],
            'extra'        => $lines->count() - 1,
            'total'        => ($known && $ongkir !== null) ? $subtotal + $ongkir : null,
            'placed_ts'    => $placed ? Carbon::parse($placed)->timestamp : 0,
            'date'         => $placed ? Carbon::parse($placed)->locale('id')->translatedFormat('j M Y') : '[TANGGAL]',
            'status_label' => self::STATUS[$o['status']],
        ];
    }    
}
