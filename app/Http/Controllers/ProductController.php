<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Mengambil ID toko dari akun yang sedang login.
    private function currentStoreId(): int
    {
        $storeId = auth()->user()?->store_id;

        abort_if(!$storeId, 403, 'Akun belum terhubung dengan toko.');

        return (int) $storeId;
    }

    // Menampilkan produk milik toko sendiri.
    public function index()
    {
        $products = Product::where('store_id', $this->currentStoreId())
            ->latest()
            ->get();

        return view('products.index', compact('products'));
    }

    // Menampilkan form tambah produk.
    public function create()
    {
        $this->currentStoreId();

        return view('products.create');
    }

    // Menyimpan produk baru dan mencatat aktivitasnya.
    public function store(Request $request)
    {
        $storeId = $this->currentStoreId();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $product = new Product($validated);
        $product->store_id = $storeId;
        $product->save();

        ActivityLogger::log(
            'product_created',
            $product,
            'Menambahkan produk ' . $product->name,
            null,
            $product->only(['name', 'category', 'price', 'stock', 'description'])
        );

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // Memastikan produk berasal dari toko sendiri.
    public function edit(Product $product)
    {
        $product = Product::where('store_id', $this->currentStoreId())
            ->findOrFail($product->id);

        return view('products.edit', compact('product'));
    }

    // Memperbarui produk dan mencatat nilai sebelum serta sesudah perubahan.
    public function update(Request $request, Product $product)
    {
        $product = Product::where('store_id', $this->currentStoreId())
            ->findOrFail($product->id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $oldValues = $product->only([
            'name', 'category', 'price', 'stock', 'description'
        ]);

        $product->update($validated);

        ActivityLogger::log(
            'product_updated',
            $product,
            'Memperbarui produk ' . $product->name,
            $oldValues,
            $product->only(['name', 'category', 'price', 'stock', 'description'])
        );

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // Menghapus produk dan mencatat data sebelum dihapus.
    public function destroy(Product $product)
    {
        $product = Product::where('store_id', $this->currentStoreId())
            ->findOrFail($product->id);

        $oldValues = $product->only([
            'name', 'category', 'price', 'stock', 'description'
        ]);

        ActivityLogger::log(
            'product_deleted',
            $product,
            'Menghapus produk ' . $product->name,
            $oldValues,
            null
        );

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
