<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    /**
     * Menampilkan riwayat aktivitas seluruh anggota pada toko Admin.
     */
    public function index(Request $request): View
    {
        $storeId = auth()->user()?->store_id;

        abort_if(!$storeId, 403, 'Akun belum terhubung dengan toko.');

        $validated = $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ], [
            'tanggal_mulai.date' => 'Tanggal mulai tidak valid.',
            'tanggal_selesai.date' => 'Tanggal selesai tidak valid.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama dengan atau setelah tanggal mulai.',
        ]);

        $tanggalMulai = $validated['tanggal_mulai'] ?? '';
        $tanggalSelesai = $validated['tanggal_selesai'] ?? '';

        $query = ActivityLog::with('user')
            ->where('store_id', $storeId);

        if ($tanggalMulai !== '') {
            $query->whereDate('created_at', '>=', $tanggalMulai);
        }

        if ($tanggalSelesai !== '') {
            $query->whereDate('created_at', '<=', $tanggalSelesai);
        }

        $activityLogs = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('activity-logs.index', compact(
            'activityLogs',
            'tanggalMulai',
            'tanggalSelesai'
        ));
    }
}
