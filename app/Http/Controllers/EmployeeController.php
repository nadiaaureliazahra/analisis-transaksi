<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $admin = $request->user();

        abort_if(
            !$admin->store_id,
            403,
            'Akun Admin belum terhubung dengan toko.'
        );

        $employees = User::query()
            ->where('store_id', $admin->store_id)
            ->where('role', 'user')
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'email',
                'created_at',
            ]);

        $totalEmployees = $employees->count();

        return view('employees.index', compact(
            'employees',
            'totalEmployees'
        ));
    }

    public function remove(
        Request $request,
        User $employee
    ): RedirectResponse {
        $admin = $request->user();

        abort_if(
            !$admin->store_id,
            403,
            'Akun Admin belum terhubung dengan toko.'
        );

        DB::transaction(function () use ($admin, $employee) {
            $employee = User::query()
                ->where('id', $employee->id)
                ->where('store_id', $admin->store_id)
                ->where('role', 'user')
                ->lockForUpdate()
                ->firstOrFail();

            $oldValues = [
                'name' => $employee->name,
                'email' => $employee->email,
                'store_id' => $employee->store_id,
            ];

            ActivityLogger::log(
                'employee_removed',
                null,
                'Mengeluarkan karyawan '
                    . $employee->name
                    . ' (' . $employee->email . ') dari toko.',
                $oldValues,
                ['store_id' => null]
            );

            $employee->store_id = null;
            $employee->save();
        });

        return redirect()
            ->route('employees.index')
            ->with('success', 'Karyawan berhasil dikeluarkan dari toko.');
    }
}
