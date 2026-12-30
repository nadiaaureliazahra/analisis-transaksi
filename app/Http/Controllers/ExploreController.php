<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class ExploreController extends Controller
{
    public function index(Request $request)
    {
        $storeId = auth()->user()?->store_id;
        abort_if(!$storeId, 403, 'Akun belum terhubung dengan toko.');

        // Kriteria analisis ditetapkan oleh sistem.
        $minSupport = 0.10;
        $minConfidence = 0.60;

        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'produk' => ['nullable', 'integer'],
        ]);

        $dateFrom = $validated['date_from'] ?? now()->startOfMonth()->toDateString();
        $dateTo = $validated['date_to'] ?? now()->endOfMonth()->toDateString();
        $produkTerpilihId = $validated['produk'] ?? '';

        $transactions = Transaction::with('product')
            ->where('store_id', $storeId)
            ->whereDate('transaction_date', '>=', $dateFrom)
            ->whereDate('transaction_date', '<=', $dateTo)
            ->latest('transaction_date')
            ->latest()
            ->get();

        $totalPenjualan = $transactions->sum('total');
        $totalProduk = $transactions->pluck('product_id')->filter()->unique()->count();

        /*
         * Satu keranjang diidentifikasi berdasarkan order_group_id.
         * Jika order_group_id tidak tersedia, setiap baris transaksi
         * diperlakukan sebagai satu keranjang tersendiri.
         */
        $semuaKelompok = $transactions->groupBy(function ($transaction) {
            if (!empty($transaction->order_group_id)) {
                return 'order:' . $transaction->order_group_id;
            }

            return 'row:' . $transaction->id;
        });

        // Bentuk setiap keranjang sebagai daftar product_id unik.
        // Keranjang tanpa produk valid tidak dimasukkan ke penyebut Support.
        $groups = $semuaKelompok
            ->map(function (Collection $items) {
                return $items
                    ->filter(fn ($transaction) => $transaction->product !== null && $transaction->product_id !== null)
                    ->unique('product_id')
                    ->map(fn ($transaction) => [
                        'id' => (int) $transaction->product_id,
                        'name' => (string) $transaction->product->name,
                    ])
                    ->values();
            })
            ->filter(fn (Collection $items) => $items->isNotEmpty())
            ->values();

        $jumlahPembelian = $groups->count();
        $jumlahKelompok = $jumlahPembelian;

        $produkById = $transactions
            ->filter(fn ($transaction) => $transaction->product !== null && $transaction->product_id !== null)
            ->mapWithKeys(fn ($transaction) => [
                (int) $transaction->product_id => (string) $transaction->product->name,
            ]);

        $daftarProduk = $produkById->sortKeys();

        // Pastikan ID produk yang dipilih tersedia.
        if (
            $produkTerpilihId !== '' &&
            !$produkById->has((int) $produkTerpilihId)
        ) {
            $produkTerpilihId = '';
        }

        // Nama produk tetap digunakan untuk konteks AI.
        $produkTerpilih = $produkTerpilihId !== ''
            ? ($produkById[(int) $produkTerpilihId] ?? '')
            : '';

        $hasilPola = [];
        $hubunganProduk = [];

        if ($jumlahPembelian > 0) {
            $frekuensi = [];

            foreach ($groups as $items) {
                foreach ($items as $item) {
                    $productId = $item['id'];
                    $frekuensi[$productId] = ($frekuensi[$productId] ?? 0) + 1;
                }
            }

            $produkIds = array_keys($frekuensi);
            sort($produkIds);

            $jumlahProdukUnik = count($produkIds);

            for ($i = 0; $i < $jumlahProdukUnik; $i++) {
                for ($j = $i + 1; $j < $jumlahProdukUnik; $j++) {
                    $idA = $produkIds[$i];
                    $idB = $produkIds[$j];
                    $bersama = 0;

                    foreach ($groups as $items) {
                        $idsDalamKeranjang = $items->pluck('id')->all();

                        if (
                            in_array($idA, $idsDalamKeranjang, true) &&
                            in_array($idB, $idsDalamKeranjang, true)
                        ) {
                            $bersama++;
                        }
                    }

                    $support = $bersama / $jumlahPembelian;

                    $confidenceAB = $frekuensi[$idA] > 0
                        ? $bersama / $frekuensi[$idA]
                        : 0;

                    $confidenceBA = $frekuensi[$idB] > 0
                        ? $bersama / $frekuensi[$idB]
                        : 0;

                    $lolosSupport = $support >= $minSupport;
                    $lolosAB = $lolosSupport && $confidenceAB >= $minConfidence;
                    $lolosBA = $lolosSupport && $confidenceBA >= $minConfidence;

                    // Aturan A -> B.
                    if ($lolosAB) {
                        $hasilPola[] = [
                            'produk_asal_id' => $idA,
                            'produk_tujuan_id' => $idB,
                            'produk_asal' => $produkById[$idA] ?? 'Produk tidak tersedia',
                            'produk_tujuan' => $produkById[$idB] ?? 'Produk tidak tersedia',
                            'support' => $support,
                            'confidence' => $confidenceAB,
                            'jumlah' => $bersama,
                            'jumlah_asal' => $frekuensi[$idA],
                        ];
                    }

                    // Aturan B -> A.
                    if ($lolosBA) {
                        $hasilPola[] = [
                            'produk_asal_id' => $idB,
                            'produk_tujuan_id' => $idA,
                            'produk_asal' => $produkById[$idB] ?? 'Produk tidak tersedia',
                            'produk_tujuan' => $produkById[$idA] ?? 'Produk tidak tersedia',
                            'support' => $support,
                            'confidence' => $confidenceBA,
                            'jumlah' => $bersama,
                            'jumlah_asal' => $frekuensi[$idB],
                        ];
                    }

                    // Hubungan produk untuk visualisasi.
                    if ($lolosAB || $lolosBA) {
                        $hubunganProduk[] = [
                            'produk_a_id' => $idA,
                            'produk_b_id' => $idB,
                            'produk_a' => $produkById[$idA] ?? 'Produk tidak tersedia',
                            'produk_b' => $produkById[$idB] ?? 'Produk tidak tersedia',
                            'support' => $support,
                            'confidence_ab' => $confidenceAB,
                            'confidence_ba' => $confidenceBA,
                            'jumlah' => $bersama,
                            'lolos_ab' => $lolosAB,
                            'lolos_ba' => $lolosBA,
                        ];
                    }
                }
            }
        }

        // Urutan berdasarkan Support tertinggi, lalu Confidence tertinggi.
        usort($hasilPola, function ($a, $b) {
            return ($b['support'] <=> $a['support'])
                ?: ($b['confidence'] <=> $a['confidence'])
                ?: ($b['jumlah'] <=> $a['jumlah']);
        });

        // Filter produk diterapkan setelah perhitungan.
        // Penyebut Support tetap menggunakan seluruh keranjang.
        if ($produkTerpilihId !== '') {
            $produkId = (int) $produkTerpilihId;

            $hasilPola = array_values(array_filter($hasilPola, function ($pola) use ($produkId) {
                return $pola['produk_asal_id'] === $produkId
                    || $pola['produk_tujuan_id'] === $produkId;
            }));

            $hubunganProduk = array_values(array_filter($hubunganProduk, function ($hubungan) use ($produkId) {
                return $hubungan['produk_a_id'] === $produkId
                    || $hubungan['produk_b_id'] === $produkId;
            }));
        }

        $jumlahPolaTampil = count($hasilPola);
        $jumlahPasanganUnik = count($hubunganProduk);
        $polaTerkuat = $hasilPola[0] ?? null;

        $rataRataSupport = $jumlahPolaTampil > 0
            ? array_sum(array_column($hasilPola, 'support')) / $jumlahPolaTampil
            : 0;

        $rataRataConfidence = $jumlahPolaTampil > 0
            ? array_sum(array_column($hasilPola, 'confidence')) / $jumlahPolaTampil
            : 0;

        return view('explore.index', compact(
            'transactions',
            'totalPenjualan',
            'totalProduk',
            'jumlahPembelian',
            'dateFrom',
            'dateTo',
            'minSupport',
            'minConfidence',
            'hasilPola',
            'jumlahKelompok',
            'daftarProduk',
            'produkTerpilih',
            'produkTerpilihId',
            'jumlahPolaTampil',
            'jumlahPasanganUnik',
            'polaTerkuat',
            'hubunganProduk',
            'rataRataSupport',
            'rataRataConfidence'
        ));
    }
}
