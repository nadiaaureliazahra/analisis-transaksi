<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Memastikan akun sudah terhubung dengan toko.
        $storeId = auth()->user()?->store_id;

        abort_if(!$storeId, 403, 'Akun belum terhubung dengan toko.');

        /*
         * Satu pembelian dihitung sebagai satu transaksi.
         * order_group_id yang sama dihitung satu kali.
         * Baris lama tanpa order_group_id dihitung masing-masing.
         */
        $countTransactionGroups = static function ($transactions): int {
            return $transactions
                ->map(function ($transaction) {
                    return $transaction->order_group_id
                        ? 'order:' . $transaction->order_group_id
                        : 'row:' . $transaction->id;
                })
                ->unique()
                ->count();
        };

        // 1. Statistik utama khusus toko sendiri.
        $totalProduk = Product::where('store_id', $storeId)->count();

        $totalTransaksi = $countTransactionGroups(
            Transaction::where('store_id', $storeId)->get()
        );

        $totalPenjualan = Transaction::where('store_id', $storeId)
            ->sum('total');

        $totalBarangTerjual = Transaction::where('store_id', $storeId)
            ->sum('quantity');

        // 2. Grafik aktivitas transaksi berdasarkan kelompok tanggal.
        $awalBulan = Carbon::now()->startOfMonth();
        $akhirBulan = Carbon::now()->endOfMonth();

        $transaksiBulanan = Transaction::query()
            ->where('store_id', $storeId)
            ->whereBetween('transaction_date', [
                $awalBulan->toDateString(),
                $akhirBulan->toDateString(),
            ])
            ->get()
            ->groupBy(function ($transaksi) {
                $tanggal = Carbon::parse($transaksi->transaction_date)->day;

                return (int) ceil($tanggal / 7);
            });

        $grafikLabels = [];
        $grafikData = [];

        for ($i = 1; $i <= 5; $i++) {
            $grafikLabels[] = 'Minggu ' . $i;

            $grafikData[] = $countTransactionGroups(
                $transaksiBulanan->get($i, collect())
            );
        }

        // 3. Tiga produk terlaris berdasarkan jumlah unit terjual.
        $produkTerlaris = Product::query()
            ->where('products.store_id', $storeId)
            ->leftJoin('transactions', function ($join) use ($storeId) {
                $join->on('products.id', '=', 'transactions.product_id')
                    ->where('transactions.store_id', '=', $storeId);
            })
            ->select(
                'products.id',
                'products.name',
                'products.stock'
            )
            ->selectRaw(
                'COALESCE(SUM(transactions.quantity), 0) AS jumlah_terjual'
            )
            ->selectRaw(
                'COALESCE(SUM(transactions.total), 0) AS nilai_penjualan'
            )
            ->groupBy(
                'products.id',
                'products.name',
                'products.stock'
            )
            ->orderByDesc('jumlah_terjual')
            ->orderBy('products.name')
            ->limit(3)
            ->get();

        // 4. Produk dengan penjualan rendah.
        $produkKurangLaku = Product::query()
            ->where('products.store_id', $storeId)
            ->leftJoin('transactions', function ($join) use ($storeId) {
                $join->on('products.id', '=', 'transactions.product_id')
                    ->where('transactions.store_id', '=', $storeId);
            })
            ->select(
                'products.id',
                'products.name',
                'products.stock'
            )
            ->selectRaw(
                'COALESCE(SUM(transactions.quantity), 0) AS jumlah_terjual'
            )
            ->selectRaw(
                'COALESCE(SUM(transactions.total), 0) AS nilai_penjualan'
            )
            ->groupBy(
                'products.id',
                'products.name',
                'products.stock'
            )
            ->orderBy('jumlah_terjual')
            ->orderBy('products.name')
            ->limit(3)
            ->get();

        // 5. Produk teratas yang benar-benar memiliki penjualan.
        $produkTeratas = $produkTerlaris
            ->firstWhere('jumlah_terjual', '>', 0);

        // 6. Perbandingan penjualan minggu ini dengan minggu sebelumnya.
        $awalMingguIni = Carbon::now()->startOfWeek();
        $akhirMingguIni = Carbon::now()->endOfWeek();

        $awalMingguLalu = $awalMingguIni->copy()->subWeek();
        $akhirMingguLalu = $akhirMingguIni->copy()->subWeek();

        $jumlahTransaksiMingguIni = $countTransactionGroups(
            Transaction::query()
                ->where('store_id', $storeId)
                ->whereBetween('transaction_date', [
                    $awalMingguIni->toDateString(),
                    $akhirMingguIni->toDateString(),
                ])
                ->get()
        );

        $penjualanMingguIni = (float) Transaction::query()
            ->where('store_id', $storeId)
            ->whereBetween('transaction_date', [
                $awalMingguIni->toDateString(),
                $akhirMingguIni->toDateString(),
            ])
            ->sum('total');

        $penjualanMingguLalu = (float) Transaction::query()
            ->where('store_id', $storeId)
            ->whereBetween('transaction_date', [
                $awalMingguLalu->toDateString(),
                $akhirMingguLalu->toDateString(),
            ])
            ->sum('total');

        if ($penjualanMingguLalu > 0) {
            $perubahanPenjualanPersen = (
                ($penjualanMingguIni - $penjualanMingguLalu)
                / $penjualanMingguLalu
            ) * 100;
        } elseif ($penjualanMingguIni > 0) {
            $perubahanPenjualanPersen = null;
        } else {
            $perubahanPenjualanPersen = 0;
        }

        if ($penjualanMingguIni > $penjualanMingguLalu) {
            $trenPenjualan = 'naik';
        } elseif ($penjualanMingguIni < $penjualanMingguLalu) {
            $trenPenjualan = 'turun';
        } else {
            $trenPenjualan = 'stabil';
        }

        // 7. Rekomendasi bisnis berdasarkan data toko sendiri.
        $rekomendasiBisnis = [];

        if ($totalTransaksi === 0) {
            $rekomendasiBisnis[] = [
                'judul' => 'Mulai catat transaksi',
                'pesan' => 'Belum ada transaksi yang tercatat. '
                    . 'Tambahkan transaksi agar aplikasi dapat '
                    . 'menampilkan analisis penjualan.',
                'jenis' => 'info',
            ];
        } else {
            if ($penjualanMingguLalu == 0 && $penjualanMingguIni > 0) {
                $rekomendasiBisnis[] = [
                    'judul' => 'Penjualan mulai tercatat',
                    'pesan' => 'Terdapat penjualan minggu ini, tetapi '
                        . 'belum ada nilai penjualan pada minggu sebelumnya '
                        . 'untuk dibandingkan.',
                    'jenis' => 'info',
                ];
            } elseif ($trenPenjualan === 'naik') {
                $rekomendasiBisnis[] = [
                    'judul' => 'Penjualan mengalami peningkatan',
                    'pesan' => 'Nilai penjualan minggu ini lebih tinggi '
                        . 'daripada minggu sebelumnya. Pertimbangkan untuk '
                        . 'menjaga ketersediaan produk yang diminati.',
                    'jenis' => 'positif',
                ];
            } elseif ($trenPenjualan === 'turun') {
                $rekomendasiBisnis[] = [
                    'judul' => 'Evaluasi penjualan',
                    'pesan' => 'Nilai penjualan minggu ini lebih rendah '
                        . 'daripada minggu sebelumnya. Periksa perubahan '
                        . 'permintaan dan aktivitas penjualan.',
                    'jenis' => 'peringatan',
                ];
            } else {
                $rekomendasiBisnis[] = [
                    'judul' => 'Penjualan relatif stabil',
                    'pesan' => 'Nilai penjualan minggu ini sama dengan '
                        . 'minggu sebelumnya. Pantau perkembangan transaksi '
                        . 'untuk melihat perubahan berikutnya.',
                    'jenis' => 'info',
                ];
            }
        }

        if ($produkKurangLaku->isNotEmpty()) {
            $produkBelumTerjual = $produkKurangLaku
                ->firstWhere('jumlah_terjual', 0);

            if ($produkBelumTerjual) {
                $rekomendasiBisnis[] = [
                    'judul' => 'Evaluasi produk yang belum terjual',
                    'pesan' => 'Produk ' . $produkBelumTerjual->name
                        . ' belum memiliki catatan penjualan. '
                        . 'Pertimbangkan untuk mengevaluasi permintaan '
                        . 'dan strategi penawarannya.',
                    'jenis' => 'peringatan',
                ];
            }
        }

        // 8. Kirim data ke halaman Dashboard.
        return view('dashboard', compact(
            'totalProduk',
            'totalTransaksi',
            'totalPenjualan',
            'totalBarangTerjual',
            'grafikLabels',
            'grafikData',
            'produkTerlaris',
            'produkTeratas',
            'produkKurangLaku',
            'jumlahTransaksiMingguIni',
            'penjualanMingguIni',
            'penjualanMingguLalu',
            'perubahanPenjualanPersen',
            'trenPenjualan',
            'rekomendasiBisnis'
        ));
    }
}
