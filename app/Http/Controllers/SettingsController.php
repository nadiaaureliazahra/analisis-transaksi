<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SettingsController extends Controller
{
    /**
     * Menampilkan halaman Pengaturan.
     */
    public function index()
    {
        $user = Auth::user();

        $settings = DB::table('user_settings')
            ->where('user_id', $user->id)
            ->first();

        // Pengaturan default jika pengguna belum memiliki data.
        if (!$settings) {
            $settings = (object) [
                'min_support' => 20,
                'min_confidence' => 60,
                'theme' => 'light',
            ];
        }

        $invitationCode = null;

        // Mengambil atau membuat kode undangan khusus Admin.
        if ($user->isAdmin() && $user->store) {
            $store = $user->store;

            if (empty($store->invitation_code)) {
                do {
                    $code = Str::upper(Str::random(8));
                } while (
                    DB::table('stores')
                        ->where('invitation_code', $code)
                        ->exists()
                );

                $store->invitation_code = $code;
                $store->save();
            }

            $invitationCode = $store->invitation_code;
        }

        return view('settings.index', compact(
            'settings',
            'invitationCode'
        ));
    }

    /**
     * Memperbarui tema aplikasi.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'theme' => [
                'required',
                'in:light,dark',
            ],
        ]);

        DB::table('user_settings')->updateOrInsert(
            [
                'user_id' => Auth::id(),
            ],
            [
                'theme' => $validated['theme'],
                'updated_at' => now(),
            ]
        );

        // Respons JSON untuk penyimpanan melalui AJAX.
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Tema berhasil diperbarui.',
                'theme' => $validated['theme'],
            ]);
        }

        // Respons biasa jika dikirim melalui form.
        return redirect()
            ->route('settings.index')
            ->with('success', 'Tema berhasil diperbarui.');
    }
}
