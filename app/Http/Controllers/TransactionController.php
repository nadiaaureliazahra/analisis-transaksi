<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class TransactionController extends Controller
{
    // Mengambil ID toko akun yang sedang login.
    private function currentStoreId(): int
    {
        $storeId = auth()->user()?->store_id;

        abort_if(!$storeId, 403, 'Akun belum terhubung dengan toko.');

        return (int) $storeId;
    }

    // Memastikan transaksi merupakan milik toko sendiri.
    private function ownedTransaction(Transaction $transaction): Transaction
    {
        return Transaction::where('store_id', $this->currentStoreId())
            ->findOrFail($transaction->id);
    }

    // Mengambil seluruh transaksi dalam satu kelompok pembelian.
    private function transactionGroupQuery(Transaction $transaction, int $storeId)
    {
        $query = Transaction::where('store_id', $storeId);

        if ($transaction->order_group_id) {
            $query->where('order_group_id', $transaction->order_group_id);
        } else {
            $query->whereKey($transaction->id);
        }

        return $query;
    }

    // Membuat daftar produk untuk deskripsi aktivitas.
    private function formatItems(array $items): string
    {
        return collect($items)
            ->map(fn ($item) => $item['product_name']
                . ' (' . $item['quantity'] . ')')
            ->implode(', ');
    }

    // Membuat keterangan perubahan produk pada transaksi.
    private function describeChanges(array $oldItems, array $newItems): string
    {
        $oldByProduct = collect($oldItems)->keyBy('product_id');
        $newByProduct = collect($newItems)->keyBy('product_id');

        $productIds = $oldByProduct->keys()
            ->merge($newByProduct->keys())
            ->unique();

        $changes = [];

        foreach ($productIds as $productId) {
            $oldItem = $oldByProduct->get($productId);
            $newItem = $newByProduct->get($productId);

            if (!$oldItem && $newItem) {
                $changes[] = 'menambahkan '
                    . $newItem['product_name']
                    . ' (' . $newItem['quantity'] . ')';
            } elseif ($oldItem && !$newItem) {
                $changes[] = 'menghapus '
                    . $oldItem['product_name']
                    . ' (' . $oldItem['quantity'] . ')';
            } elseif ((int) $oldItem['quantity'] !== (int) $newItem['quantity']) {
                $changes[] = 'mengubah '
                    . $newItem['product_name']
                    . ' dari ' . $oldItem['quantity']
                    . ' menjadi ' . $newItem['quantity'];
            }
        }

        return empty($changes)
            ? 'Memperbarui tanggal atau waktu pembelian.'
            : 'Mengubah pembelian: ' . implode(', ', $changes) . '.';
    }

    /**
     * Menampilkan riwayat transaksi.
     */
    public function index()
    {
        $transactions = Transaction::with('product')
            ->where('store_id', $this->currentStoreId())
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        return view('transactions.index', compact('transactions'));
    }

    /**
     * Menampilkan formulir tambah transaksi.
     */
    public function create()
    {
        $products = Product::where('store_id', $this->currentStoreId())
            ->orderBy('name')
            ->get();

        return view('transactions.create', compact('products'));
    }

    /**
     * Menyimpan satu pembelian yang dapat berisi beberapa produk.
     */
    public function store(Request $request)
    {
        $storeId = $this->currentStoreId();

        $validated = $request->validate([
            'transaction_date' => ['required', 'date'],
            'transaction_time' => ['nullable', 'date_format:H:i'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('products', 'id')
                    ->where(fn ($query) => $query->where('store_id', $storeId)),
            ],
            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        DB::transaction(function () use ($validated, $storeId) {
            $items = collect($validated['items']);

            $products = Product::where('store_id', $storeId)
                ->whereIn('id', $items->pluck('product_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $orderGroupId = (string) Str::uuid();

            $date = Carbon::parse(
                $validated['transaction_date']
            )->format('Y-m-d');

            $time = $validated['transaction_time']
                ?? now()->format('H:i');

            $dateTime = Carbon::parse(
                $date . ' ' . $time
            )->format('Y-m-d H:i:s');

            $loggedItems = [];
            $newTransaction = null;

            foreach ($items as $index => $item) {
                $product = $products->get(
                    (int) $item['product_id']
                );

                $quantity = (int) $item['quantity'];

                if (!$product || $product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        "items.$index.quantity" =>
                            'Stok produk '
                            . ($product->name ?? 'yang dipilih')
                            . ' tidak mencukupi. Stok tersedia: '
                            . ($product->stock ?? 0)
                            . '.',
                    ]);
                }

                $price = (float) $product->price;

                $newTransaction = new Transaction([
                    'product_id' => $product->id,
                    'transaction_date' => $dateTime,
                    'quantity' => $quantity,
                    'price' => $price,
                    'total' => $price * $quantity,
                    'order_group_id' => $orderGroupId,
                ]);

                $newTransaction->store_id = $storeId;
                $newTransaction->save();

                $product->decrement('stock', $quantity);

                $loggedItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $quantity,
                    'price' => $price,
                    'total' => $price * $quantity,
                ];
            }

            ActivityLogger::log(
                'transaction_created',
                $newTransaction,
                'Menambahkan pembelian: '
                    . $this->formatItems($loggedItems) . '.',
                null,
                [
                    'transaction_date' => $dateTime,
                    'items' => $loggedItems,
                ]
            );
        });

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }

    /**
     * Menampilkan seluruh produk dalam satu pembelian.
     */
    public function edit(Transaction $transaction)
    {
        $transaction = $this->ownedTransaction($transaction);
        $storeId = $this->currentStoreId();

        $transactionItems = $this->transactionGroupQuery(
            $transaction,
            $storeId
        )
            ->with('product')
            ->orderBy('id')
            ->get();

        $products = Product::where('store_id', $storeId)
            ->orderBy('name')
            ->get();

        return view('transactions.edit', compact(
            'transaction',
            'transactionItems',
            'products'
        ));
    }

    /**
     * Memperbarui seluruh detail dalam satu pembelian.
     */
    public function update(
        Request $request,
        Transaction $transaction
    ) {
        $transaction = $this->ownedTransaction($transaction);
        $storeId = $this->currentStoreId();

        $validated = $request->validate([
            'transaction_date' => ['required', 'date'],
            'transaction_time' => ['required', 'date_format:H:i'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('products', 'id')
                    ->where(fn ($query) => $query->where('store_id', $storeId)),
            ],
            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        DB::transaction(function () use (
            $validated,
            $transaction,
            $storeId
        ) {
            $oldItems = $this->transactionGroupQuery(
                $transaction,
                $storeId
            )
                ->with('product')
                ->orderBy('id')
                ->get();

            $oldValues = $oldItems->map(function ($item) {
                return [
                    'product_id' => $item->product_id,
                    'product_name' => $item->product?->name ?? 'Produk tidak ditemukan',
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'total' => $item->total,
                ];
            })->values()->all();

            $oldQuantities = $oldItems
                ->groupBy('product_id')
                ->map(fn ($rows) => $rows->sum('quantity'));

            $newItems = collect($validated['items']);

            $productIds = $oldItems->pluck('product_id')
                ->merge($newItems->pluck('product_id'))
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->sort()
                ->values();

            $products = Product::where('store_id', $storeId)
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Kembalikan stok transaksi lama.
            foreach ($oldQuantities as $productId => $quantity) {
                $product = $products->get((int) $productId);

                if ($product) {
                    $product->increment('stock', (int) $quantity);
                }
            }

            // Periksa dan kurangi stok transaksi baru.
            foreach ($newItems as $index => $item) {
                $product = $products->get(
                    (int) $item['product_id']
                );

                $quantity = (int) $item['quantity'];

                if (!$product || $product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        "items.$index.quantity" =>
                            'Stok produk '
                            . ($product->name ?? 'yang dipilih')
                            . ' tidak mencukupi. Stok tersedia: '
                            . ($product->stock ?? 0)
                            . '.',
                    ]);
                }

                $product->decrement('stock', $quantity);
            }

            $date = Carbon::parse(
                $validated['transaction_date']
            )->format('Y-m-d');

            $time = $validated['transaction_time'];

            $dateTime = Carbon::parse(
                $date . ' ' . $time
            )->format('Y-m-d H:i:s');

            $orderGroupId = $transaction->order_group_id
                ?: (string) Str::uuid();

            // Hapus detail lama dalam grup pembelian.
            foreach ($oldItems as $oldItem) {
                $oldItem->delete();
            }

            // Simpan detail baru.
            $loggedItems = [];
            $newTransaction = null;

            foreach ($newItems as $item) {
                $product = $products->get(
                    (int) $item['product_id']
                );

                $quantity = (int) $item['quantity'];
                $price = (float) $product->price;

                $newTransaction = new Transaction([
                    'product_id' => $product->id,
                    'transaction_date' => $dateTime,
                    'quantity' => $quantity,
                    'price' => $price,
                    'total' => $price * $quantity,
                    'order_group_id' => $orderGroupId,
                ]);

                $newTransaction->store_id = $storeId;
                $newTransaction->save();

                $loggedItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $quantity,
                    'price' => $price,
                    'total' => $price * $quantity,
                ];
            }

            $description = $this->describeChanges(
                $oldValues,
                $loggedItems
            );

            ActivityLogger::log(
                'transaction_updated',
                $newTransaction,
                $description,
                [
                    'items' => $oldValues,
                ],
                [
                    'transaction_date' => $dateTime,
                    'items' => $loggedItems,
                ]
            );
        });

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    /**
     * Menghapus satu pembelian beserta seluruh detailnya.
     */
    public function destroy(Transaction $transaction)
    {
        $transaction = $this->ownedTransaction($transaction);
        $storeId = $this->currentStoreId();

        DB::transaction(function () use ($transaction, $storeId) {
            $items = $this->transactionGroupQuery(
                $transaction,
                $storeId
            )
                ->with('product')
                ->orderBy('id')
                ->get();

            // Simpan data sebelum transaksi dihapus.
            $oldValues = $items->map(function ($item) {
                return [
                    'product_id' => $item->product_id,
                    'product_name' => $item->product?->name ?? 'Produk tidak ditemukan',
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'total' => $item->total,
                ];
            })->values()->all();

            $products = Product::where('store_id', $storeId)
                ->whereIn(
                    'id',
                    $items->pluck('product_id')->unique()
                )
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Kembalikan stok dan hapus detail transaksi.
            foreach ($items as $item) {
                $product = $products->get(
                    (int) $item->product_id
                );

                if ($product) {
                    $product->increment(
                        'stock',
                        (int) $item->quantity
                    );
                }

                $item->delete();
            }

            $description = 'Menghapus pembelian: '
                . $this->formatItems($oldValues) . '.';

            ActivityLogger::log(
                'transaction_deleted',
                $transaction,
                $description,
                [
                    'items' => $oldValues,
                ],
                null
            );
        });

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}
