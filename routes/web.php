<?php

use App\Http\Controllers\AIController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'app' => 'Analisis Transaksi'
    ]);
});

Route::middleware('auth')->group(function () {

    // Dashboard: Admin dan User
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Produk: Admin dan User boleh melihat daftar
    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index');

    // Transaksi: Admin dan User boleh melihat dan menambahkan
    Route::get('/transactions', [TransactionController::class, 'index'])
        ->name('transactions.index');

    Route::get('/transactions/create', [TransactionController::class, 'create'])
        ->name('transactions.create');

    Route::post('/transactions', [TransactionController::class, 'store'])
        ->name('transactions.store');

    // Khusus Admin
    Route::middleware('admin')->group(function () {
        Route::resource('products', ProductController::class)
            ->except(['index', 'show']);

        Route::resource('transactions', TransactionController::class)
            ->only(['edit', 'update', 'destroy']);
    // Manajemen Karyawan
Route::get('/employees', [EmployeeController::class, 'index'])
    ->name('employees.index');

Route::patch('/employees/{employee}/remove', [EmployeeController::class, 'remove'])
    ->name('employees.remove');

        // Riwayat aktivitas hanya dapat diakses Admin
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])
            ->name('activity-logs.index');
    });

    // Explore Pola: Admin dan User
    Route::get('/explore', [ExploreController::class, 'index'])
        ->name('explore.index');

    // AI Assistant: Admin dan User
    Route::post('/explore/ai', [AIController::class, 'ask'])
        ->name('explore.ai');

    // Pengaturan Akun
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Pengaturan Aplikasi
    Route::get('/settings', [SettingsController::class, 'index'])
        ->name('settings.index');

    Route::post('/settings', [SettingsController::class, 'update'])
        ->name('settings.update');
});

require __DIR__.'/auth.php';
