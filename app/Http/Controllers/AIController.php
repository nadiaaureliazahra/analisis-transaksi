<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIController extends Controller
{
    public function ask(Request $request)
    {
        $validated = $request->validate([
            'pertanyaan' => ['required', 'string', 'max:5000'],
            'mode' => ['nullable', 'in:analisis,chat'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'min_support' => ['nullable', 'numeric', 'gt:0', 'lte:1'],
            'min_confidence' => ['nullable', 'numeric', 'gt:0', 'lte:1'],
            'produk' => ['nullable', 'string', 'max:255'],
        ]);

        $user = auth()->user();
        $storeId = $user?->store_id;

        abort_if(!$storeId, 403, 'Akun belum terhubung dengan toko.');

        $apiKey = config('services.gemini.api_key');
        $model = config('services.gemini.model');
        $mode = $validated['mode'] ?? 'chat';

        if (empty($apiKey) || empty($model)) {
            return response()->json([
                'success' => false,
                'message' => 'Konfigurasi Gemini belum lengkap. Periksa API key dan model pada file konfigurasi.',
            ], 500);
        }

        try {
            $konteks = $this->buildContext($validated, $storeId);

            if ($mode === 'analisis') {
                $systemInstruction = <<<'PROMPT'
Kamu adalah AI Business Analyst untuk aplikasi analisis pola transaksi toko.

TUGAS:
Analisis data yang diberikan dan bantu pemilik toko memahami temuan serta peluang bisnis secara realistis.

ATURAN ANALISIS:
- Gunakan hanya angka dan informasi yang benar-benar tersedia dalam konteks.
- Jangan mengarang angka, nama produk, jumlah transaksi, atau hasil analisis.
- Pertimbangkan Support, Confidence, dan jumlah kelompok pembelian secara bersama-sama. Jangan memilih temuan hanya karena Confidence tinggi.
- Support adalah proporsi seluruh kelompok pembelian yang mengandung kombinasi produk.
- Confidence adalah proporsi kelompok yang mengandung produk asal dan juga mengandung produk tujuan.
- Jangan menyimpulkan sebab-akibat atau urutan waktu pembelian dari hubungan antarproduk.
- Jika jumlah kelompok pembelian sedikit atau data terbatas, jelaskan keterbatasannya.
- Berikan 1 sampai 2 rekomendasi praktis yang relevan, misalnya penempatan produk, bundling, atau cross-selling. Jangan menjanjikan peningkatan penjualan.

GAYA PENULISAN:
- Bahasa Indonesia yang sederhana, jelas, dan mudah dipahami pemilik toko.
- Langsung ke temuan utama, tanpa pembukaan panjang.
- Panjang jawaban menyesuaikan data; cukup lengkap tetapi tidak bertele-tele.
- Gunakan Markdown sederhana: **bold** untuk temuan dan angka penting, judul bagian pendek bila diperlukan, dan bullet untuk rekomendasi jika membantu.
- Hindari paragraf yang terlalu panjang dan pengulangan informasi.
PROMPT;

                $temperature = 0.35;
                $maxOutputTokens = 900;
            } else {
                $systemInstruction = <<<'PROMPT'
Kamu adalah Asisten Analisis Transaksi pada aplikasi analisis pola pembelian.

TUGAS:
Jawab pertanyaan pengguna berdasarkan data transaksi dan pola pembelian yang disediakan dalam konteks.

ATURAN JAWABAN:
- Gunakan bahasa Indonesia yang natural, ramah, sederhana, dan mudah dipahami orang awam.
- Jawab sesuai kebutuhan pertanyaan. Pertanyaan sederhana cukup dijawab singkat; pertanyaan yang membutuhkan analisis boleh dijelaskan lebih lengkap.
- Jangan terlalu singkat sampai informasi penting hilang, tetapi jangan bertele-tele.
- Mulai dari jawaban inti. Hindari pembukaan seperti "Tentu, saya akan membantu" atau mengulang pertanyaan pengguna.
- Gunakan **bold** untuk kesimpulan, nama produk, angka, atau informasi yang penting.
- Pisahkan ide menjadi paragraf pendek. Gunakan bullet atau penomoran jika ada beberapa poin, langkah, atau rekomendasi.
- Gunakan subjudul singkat hanya jika jawaban memiliki beberapa bagian. Jangan membuat tabel kecuali memang membantu membandingkan beberapa data.
- Jelaskan istilah teknis dengan bahasa sederhana jika diperlukan. Jangan memberikan definisi panjang jika tidak diminta.
- Jika memberi rekomendasi, sertakan alasan singkat dan batasi pada saran yang relevan.
- Gunakan hanya data yang tersedia. Jika informasi tidak ada, katakan dengan jelas bahwa data belum tersedia.
- Jangan mengarang angka atau menyatakan hubungan pembelian sebagai sebab-akibat.
- Support adalah proporsi seluruh kelompok pembelian yang mengandung kombinasi produk.
- Confidence adalah proporsi kelompok yang mengandung produk asal dan juga mengandung produk tujuan.
- Hubungan produk tidak menunjukkan produk mana yang dibeli lebih dahulu.
- Jangan mengubah data, satuan, atau nilai metrik yang diberikan.
PROMPT;

                $temperature = 0.55;
                $maxOutputTokens = 1200;
            }

            $response = Http::connectTimeout(15)
                ->timeout(90)
                ->retry(2, 1000)
                ->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}",
                    [
                        'systemInstruction' => [
                            'parts' => [
                                ['text' => $systemInstruction],
                            ],
                        ],
                        'contents' => [
                            [
                                'role' => 'user',
                                'parts' => [
                                    [
                                        'text' =>
                                            "KONTEKS DATA TOKO:\n"
                                            . $konteks
                                            . "\n\nPERTANYAAN / TUGAS:\n"
                                            . $validated['pertanyaan'],
                                    ],
                                ],
                            ],
                        ],
                        'generationConfig' => [
                            'temperature' => $temperature,
                            'maxOutputTokens' => $maxOutputTokens,
                        ],
                    ]
                );

            if (!$response->successful()) {
                Log::error('Gemini API request failed', [
                    'status' => $response->status(),
                    'response' => $response->json(),
                    'mode' => $mode,
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'AI belum dapat memproses permintaan. Silakan coba lagi beberapa saat.',
                ], 502);
            }

            $parts = $response->json('candidates.0.content.parts', []);

            $jawaban = collect($parts)
                ->pluck('text')
                ->filter(fn ($text) =>
                    is_string($text) && trim($text) !== ''
                )
                ->implode("\n");

            if (trim($jawaban) === '') {
                Log::warning('Gemini returned an empty answer', [
                    'response' => $response->json(),
                    'mode' => $mode,
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'AI belum menghasilkan jawaban. Silakan coba dengan pertanyaan lain.',
                ], 502);
            }

            return response()->json([
                'success' => true,
                'jawaban' => trim($jawaban),
            ]);

        } catch (\Throwable $exception) {
            Log::error('Gemini AI exception', [
                'message' => $exception->getMessage(),
                'mode' => $mode,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kendala saat menghubungi AI. Silakan coba lagi.',
            ], 500);
        }
    }

    /**
     * Menyusun konteks AI dengan aturan pengelompokan yang sama
     * seperti ExploreController.
     */
    private function buildContext(array $validated, int $storeId): string
    {
        $dateFrom = $validated['date_from']
            ?? now()->startOfMonth()->toDateString();

        $dateTo = $validated['date_to']
            ?? now()->endOfMonth()->toDateString();

        // Samakan nilai default dengan kriteria pada ExploreController.
        $minSupport = (float) ($validated['min_support'] ?? 0.10);
        $minConfidence = (float) ($validated['min_confidence'] ?? 0.60);
        $produkTerpilih = $validated['produk'] ?? '';

        $transactions = Transaction::with('product')
            ->where('store_id', $storeId)
            ->whereDate('transaction_date', '>=', $dateFrom)
            ->whereDate('transaction_date', '<=', $dateTo)
            ->latest('transaction_date')
            ->latest()
            ->get();

        $jumlahBarisTransaksi = $transactions->count();
        $totalPenjualan = $transactions->sum('total');

        $totalProduk = $transactions
            ->pluck('product_id')
            ->filter()
            ->unique()
            ->count();

        /*
         * Samakan identitas kelompok dengan ExploreController:
         * order_group_id untuk satu pembelian, atau ID baris
         * transaksi jika order_group_id tidak tersedia.
         */
        $semuaKelompok = $transactions->groupBy(function ($transaction) {
            if (!empty($transaction->order_group_id)) {
                return 'order:' . $transaction->order_group_id;
            }

            return 'row:' . $transaction->id;
        });

        // Setiap kelompok berisi product_id unik yang memiliki relasi produk valid.
        $groups = $semuaKelompok
            ->map(function (Collection $items) {
                return $items
                    ->filter(fn ($transaction) =>
                        $transaction->product !== null
                        && $transaction->product_id !== null
                    )
                    ->unique('product_id')
                    ->map(fn ($transaction) => [
                        'id' => (int) $transaction->product_id,
                        'name' => (string) $transaction->product->name,
                    ])
                    ->values();
            })
            ->filter(fn (Collection $items) => $items->isNotEmpty())
            ->values();

        // Penyebut Support mencakup semua kelompok dengan produk valid,
        // termasuk kelompok yang hanya berisi satu produk.
        $jumlahKelompok = $groups->count();

        $produkById = $transactions
            ->filter(fn ($transaction) =>
                $transaction->product !== null
                && $transaction->product_id !== null
            )
            ->mapWithKeys(fn ($transaction) => [
                (int) $transaction->product_id => (string) $transaction->product->name,
            ]);

        $frekuensi = [];
        $hasilPola = [];
        $hubunganProduk = [];

        if ($jumlahKelompok > 0) {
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
                            in_array($idA, $idsDalamKeranjang, true)
                            && in_array($idB, $idsDalamKeranjang, true)
                        ) {
                            $bersama++;
                        }
                    }

                    $support = $bersama / $jumlahKelompok;
                    $confidenceAB = $frekuensi[$idA] > 0
                        ? $bersama / $frekuensi[$idA]
                        : 0;

                    $confidenceBA = $frekuensi[$idB] > 0
                        ? $bersama / $frekuensi[$idB]
                        : 0;

                    $lolosSupport = $support >= $minSupport;
                    $lolosAB = $lolosSupport && $confidenceAB >= $minConfidence;
                    $lolosBA = $lolosSupport && $confidenceBA >= $minConfidence;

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

        // Samakan urutan dengan ExploreController.
        usort($hasilPola, function ($a, $b) {
            return ($b['support'] <=> $a['support'])
                ?: ($b['confidence'] <=> $a['confidence'])
                ?: ($b['jumlah'] <=> $a['jumlah']);
        });

        // Filter produk diterapkan setelah perhitungan; penyebut Support tetap.
        if ($produkTerpilih !== '') {
            $produkIdsTerpilih = $transactions
                ->filter(fn ($transaction) =>
                    $transaction->product !== null
                    && $transaction->product->name === $produkTerpilih
                )
                ->pluck('product_id')
                ->filter()
                ->unique()
                ->map(fn ($id) => (int) $id)
                ->all();

            $hasilPola = array_values(array_filter(
                $hasilPola,
                fn ($pola) =>
                    in_array($pola['produk_asal_id'], $produkIdsTerpilih, true)
                    || in_array($pola['produk_tujuan_id'], $produkIdsTerpilih, true)
            ));

            $hubunganProduk = array_values(array_filter(
                $hubunganProduk,
                fn ($hubungan) =>
                    in_array($hubungan['produk_a_id'], $produkIdsTerpilih, true)
                    || in_array($hubungan['produk_b_id'], $produkIdsTerpilih, true)
            ));
        }

        $jumlahPolaTampil = count($hasilPola);

        $rataRataSupport = $jumlahPolaTampil > 0
            ? array_sum(array_column($hasilPola, 'support')) / $jumlahPolaTampil
            : 0;

        $rataRataConfidence = $jumlahPolaTampil > 0
            ? array_sum(array_column($hasilPola, 'confidence')) / $jumlahPolaTampil
            : 0;

        $konteks = [
            'halaman' => 'Explore Pola',

            'periode' => [
                'tanggal_mulai' => $dateFrom,
                'tanggal_selesai' => $dateTo,
            ],

            'kriteria' => [
                'support_minimum' => $minSupport,
                'confidence_minimum' => $minConfidence,
                'produk_dipilih' => $produkTerpilih ?: null,
            ],

            'ringkasan' => [
                'jumlah_kelompok_pembelian' => $jumlahKelompok,
                'jumlah_pembelian' => $jumlahKelompok,
                'jumlah_baris_transaksi' => $jumlahBarisTransaksi,
                'jumlah_produk' => $totalProduk,
                'total_penjualan' => (float) $totalPenjualan,
                'jumlah_pola_ditampilkan' => $jumlahPolaTampil,
                'rata_rata_support' => $rataRataSupport,
                'rata_rata_confidence' => $rataRataConfidence,
            ],

            'pola_terkuat' => $hasilPola[0] ?? null,

            'hubungan_antarproduk' => array_slice(
                $hubunganProduk,
                0,
                20
            ),

            'pola' => array_slice(
                $hasilPola,
                0,
                25
            ),
        ];

        return json_encode(
            $konteks,
            JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
        ) ?: '{}';
    }
}
