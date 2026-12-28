<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi - Analisis Transaksi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f5f6fb; color: #1e293b; }
        .container { width: min(950px, calc(100% - 32px)); margin: 35px auto; }
        .header { padding: 28px; border-radius: 16px 16px 0 0; color: white; background: linear-gradient(115deg, #7654f6, #3189ed); }
        .header h1 { margin: 0 0 9px; font-size: 25px; }
        .header p { margin: 0; font-size: 14px; line-height: 1.6; }
        .card { padding: 28px; border: 1px solid #e7e9f2; border-radius: 0 0 16px 16px; background: white; }
        .field { margin-bottom: 23px; min-width: 0; }
        label { display: block; margin-bottom: 9px; font-size: 14px; font-weight: bold; }
        input, select { width: 100%; min-height: 44px; padding: 10px 12px; border: 1px solid #dbe1ed; border-radius: 9px; background: white; color: #1e293b; font: inherit; font-size: 14px; }
        input:focus, select:focus { outline: none; border-color: #8170ed; box-shadow: 0 0 0 3px #8170ed20; }
        .date-time { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .section-heading { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin: 28px 0 16px; }
        .section-heading h2 { font-size: 18px; }
        .items-container { display: grid; gap: 14px; }
        .item-row { display: grid; grid-template-columns: minmax(0, 1fr) 130px auto; align-items: end; gap: 14px; padding: 18px; border: 1px solid #e5e7eb; border-radius: 12px; background: #fafbff; }
        .item-row .field { margin-bottom: 0; }
        .btn { display: inline-flex; justify-content: center; align-items: center; gap: 8px; min-height: 42px; padding: 10px 14px; border: none; border-radius: 9px; font: inherit; font-size: 13px; font-weight: bold; text-decoration: none; cursor: pointer; }
        .btn-primary { background: #5146e5; color: white; }
        .btn-secondary { border: 1px solid #dbe1ed; background: white; color: #334155; }
        .btn-delete { background: #fff0f0; color: #d92d45; }
        .actions { display: flex; justify-content: flex-end; flex-wrap: wrap; gap: 10px; margin-top: 28px; }
        .error-box { padding: 15px 18px; margin-bottom: 22px; border: 1px solid #fecaca; border-radius: 10px; background: #fef2f2; color: #b91c1c; font-size: 14px; }
        .error-box ul { padding-left: 20px; margin-top: 8px; }
        .hint { margin-top: 12px; color: #64748b; font-size: 12px; line-height: 1.7; }

        @media (max-width: 650px) {
            .container { margin: 16px auto; }
            .header, .card { padding: 20px; }
            .date-time, .item-row { grid-template-columns: 1fr; }
            .actions { flex-direction: column-reverse; }
            .actions .btn { width: 100%; }
        }
    </style>
</head>
<body>
<main class="container">
    <header class="header">
        <h1><i class="bi bi-pencil-square"></i> Edit Transaksi</h1>
        <p>Ubah tanggal, jam, produk, dan jumlah barang dalam satu pembelian.</p>
    </header>

    <section class="card">

        @if ($errors->any())
            <div class="error-box">
                <strong>Periksa kembali data berikut:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('transactions.update', $transaction) }}" method="POST" id="editTransactionForm">
            @csrf
            @method('PUT')

            <div class="date-time">
                <div class="field">
                    <label for="transaction_date">Tanggal Transaksi</label>
                    <input
                        type="date"
                        name="transaction_date"
                        id="transaction_date"
                        value="{{ old('transaction_date', \Carbon\Carbon::parse($transaction->transaction_date)->format('Y-m-d')) }}"
                        required
                    >
                </div>

                <div class="field">
                    <label for="transaction_time">Jam Transaksi</label>
                    <input
                        type="time"
                        name="transaction_time"
                        id="transaction_time"
                        value="{{ old('transaction_time', \Carbon\Carbon::parse($transaction->transaction_date)->format('H:i')) }}"
                        required
                    >
                </div>
            </div>

            <div class="section-heading">
                <h2>Produk dalam Pembelian</h2>
                <button type="button" class="btn btn-secondary" id="addItemButton">
                    <i class="bi bi-plus-lg"></i> Tambah Produk
                </button>
            </div>

            <div class="items-container" id="itemsContainer">
                @foreach ($transactionItems as $index => $item)
                    <div class="item-row">
                        <div class="field">
                            <label>Produk</label>
                            <select name="items[{{ $index }}][product_id]" class="product-select" required>
                                <option value="">Pilih produk</option>
                                @foreach ($products as $product)
                                    <option
                                        value="{{ $product->id }}"
                                        {{ (string) old("items.$index.product_id", $item->product_id) === (string) $product->id ? 'selected' : '' }}
                                    >
                                        {{ $product->name }} — Stok: {{ $product->stock }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label>Jumlah</label>
                            <input
                                type="number"
                                name="items[{{ $index }}][quantity]"
                                value="{{ old("items.$index.quantity", $item->quantity) }}"
                                min="1"
                                step="1"
                                required
                            >
                        </div>

                        <button type="button" class="btn btn-delete remove-item-button">
                            <i class="bi bi-trash3"></i> Hapus
                        </button>
                    </div>
                @endforeach
            </div>

            <p class="hint">
                Semua produk dalam pembelian ini akan disimpan sekaligus.
                Harga dihitung ulang berdasarkan harga produk saat ini.
            </p>

            <div class="actions">
                <a href="{{ route('transactions.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </section>
</main>

<script>
    const container = document.getElementById('itemsContainer');
    const addButton = document.getElementById('addItemButton');

    const productOptions = {{ Illuminate\Support\Js::from(
        $products->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'stock' => $product->stock,
            ];
        })->values()->all()
    ) }};

    let nextIndex = {{ $transactionItems->count() }};

    function escapeHtml(value) {
        const element = document.createElement('span');
        element.textContent = String(value);
        return element.innerHTML;
    }

    function buildProductOptions() {
        let html = '<option value="">Pilih produk</option>';

        productOptions.forEach(function (product) {
            html += '<option value="' + product.id + '">' +
                escapeHtml(product.name) +
                ' — Stok: ' + product.stock +
                '</option>';
        });

        return html;
    }

    function addItemRow() {
        const row = document.createElement('div');
        row.className = 'item-row';

        row.innerHTML =
            '<div class="field">' +
                '<label>Produk</label>' +
                '<select name="items[' + nextIndex + '][product_id]" class="product-select" required>' +
                    buildProductOptions() +
                '</select>' +
            '</div>' +
            '<div class="field">' +
                '<label>Jumlah</label>' +
                '<input type="number" name="items[' + nextIndex + '][quantity]" value="1" min="1" step="1" required>' +
            '</div>' +
            '<button type="button" class="btn btn-delete remove-item-button">' +
                '<i class="bi bi-trash3"></i> Hapus' +
            '</button>';

        container.appendChild(row);
        nextIndex++;
        updateRemoveButtons();
    }

    function updateRemoveButtons() {
        const rows = container.querySelectorAll('.item-row');

        rows.forEach(function (row) {
            const button = row.querySelector('.remove-item-button');
            const disabled = rows.length === 1;

            button.disabled = disabled;
            button.style.opacity = disabled ? '0.45' : '1';
            button.style.cursor = disabled ? 'not-allowed' : 'pointer';
        });
    }

    addButton.addEventListener('click', addItemRow);

    container.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-item-button');

        if (!button) return;

        if (container.querySelectorAll('.item-row').length > 1) {
            button.closest('.item-row').remove();
            updateRemoveButtons();
        }
    });

    document.getElementById('editTransactionForm')
        .addEventListener('submit', function (event) {
            const selects = Array.from(container.querySelectorAll('.product-select'));
            const ids = selects.map(function (select) {
                return select.value;
            });

            if (ids.some(function (id) { return id === ''; })) {
                event.preventDefault();
                alert('Pilih produk untuk setiap baris.');
                return;
            }

            if (new Set(ids).size !== ids.length) {
                event.preventDefault();
                alert('Setiap produk hanya boleh dipilih satu kali.');
            }
        });

    updateRemoveButtons();
</script>
</body>
</html>
