
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            $admin = DB::table('users')
                ->where('role', 'admin')
                ->orderBy('id')
                ->first();

            if (!$admin) {
                throw new RuntimeException(
                    'Akun Admin belum ditemukan.'
                );
            }

            $storeId = DB::table('stores')->insertGetId([
                'name' => 'Toko Pertama',
                'invitation_code' => Str::upper(Str::random(10)),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('users')->update([
                'store_id' => $storeId,
            ]);

            DB::table('products')->update([
                'store_id' => $storeId,
            ]);

            DB::table('transactions')->update([
                'store_id' => $storeId,
            ]);
        });
    }

    public function down(): void
    {
        // Data toko tidak dihapus otomatis agar data tetap aman.
    }
};
