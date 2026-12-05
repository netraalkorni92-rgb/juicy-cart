<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class TrackingController extends Controller
{
     private const STEPS = [
        1 => 'Pesanan masuk',
        2 => 'Dikonfirmasi admin',
        3 => 'Dalam perjalanan',
        4 => 'Bongkar muat',
        5 => 'Pesanan selesai',
    ];

    public function index(Request $request)
    {
        $kode  = mb_substr(trim((string) $request->query('kode', '')), 0, 40);
        $order = null;

        if ($kode !== '') {
            $found = collect(config('orders'))->first(fn ($o) =>
                strcasecmp($o['number'], $kode) === 0 || strcasecmp($o['barcode'], $kode) === 0
            );
            $order = $found ? $this->prepare($found) : null;
        }

        return view('tracking.index', [
            'kode'     => $kode,
            'order'    => $order,
            'notFound' => $kode !== '' && !$order,
        ]);
    }

    private function when(?string $t): ?string
    {
        return $t ? Carbon::parse($t)->locale('id')->translatedFormat('j M Y, H:i') : null;
    }

    private function prepare(array $o): array
    {
        $products = collect(config('products'));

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
                'image' => $p['image'] ?? null,
                'unit'  => $i['unit'] === 'peti' ? 'Peti' : ($i['unit'] === '1000' ? '1 kg' : '500 g'),
                'qty'   => $i['qty'],
                'price' => $unitPrice === null ? null : round($unitPrice),
                'total' => $unitPrice === null ? null : round($unitPrice * $i['qty']),
            ];
        })->all();

        $known    = collect($lines)->every(fn ($l) => $l['total'] !== null);
        $subtotal = collect($lines)->sum('total');
        $ongkir   = $o['ongkir'] ?? null;
        $finished = $o['status'] === 5;

        $steps = [];
        foreach (self::STEPS as $n => $label) {
            $steps[] = [
                'n'     => $n,
                'label' => $label,
                'state' => ($finished || $n < $o['status']) ? 'done' : ($n === $o['status'] ? 'current' : 'todo'),
                'at'    => $this->when($o['log'][$n] ?? null),
            ];
        }

        return $o + [
            'lines'        => $lines,
            'known'        => $known,
            'subtotal'     => $subtotal,
            'total'        => ($known && $ongkir !== null) ? $subtotal + $ongkir : null,
            'steps'        => $steps,
            'finished'     => $finished,
            'in_transit'   => in_array($o['status'], [3, 4], true),
            'status_label' => self::STEPS[$o['status']],
            'placed_at'    => $this->when($o['log'][1] ?? null),
            'arrived_at'   => $this->when($o['log'][5] ?? null),
        ];
    }
}
