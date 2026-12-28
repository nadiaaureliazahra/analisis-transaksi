<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    /**
     * Menampilkan riwayat aktivitas seluruh anggota pada toko Admin.
     */
    public function index(): View
    {
        $storeId = auth()->user()?->store_id;

        abort_if(!$storeId, 403, 'Akun belum terhubung dengan toko.');

        $activityLogs = ActivityLog::with('user')
            ->where('store_id', $storeId)
            ->latest()
            ->paginate(15);

        return view('activity-logs.index', compact('activityLogs'));
    }
}
