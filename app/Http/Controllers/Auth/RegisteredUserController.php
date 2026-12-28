<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'registration_type' => ['required', 'in:create_store,join_store'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'store_name' => [
                'required_if:registration_type,create_store',
                'nullable',
                'string',
                'max:255',
            ],
            'invitation_code' => [
                'required_if:registration_type,join_store',
                'nullable',
                'string',
                'exists:stores,invitation_code',
            ],
        ], [
            'store_name.required_if' => 'Nama toko wajib diisi.',
            'invitation_code.required_if' => 'Kode undangan wajib diisi.',
            'invitation_code.exists' => 'Kode undangan tidak ditemukan.',
        ]);

        $user = DB::transaction(function () use ($request) {
            if ($request->registration_type === 'create_store') {

                // Membuat kode undangan yang unik.
                do {
                    $invitationCode = Str::upper(Str::random(8));
                } while (
                    Store::where('invitation_code', $invitationCode)->exists()
                );

                // Membuat toko baru.
                $store = Store::create([
                    'name' => $request->store_name,
                    'invitation_code' => $invitationCode,
                ]);

                // Membuat akun pemilik toko sebagai Admin.
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'role' => 'admin',
                ]);

                $user->store_id = $store->id;
                $user->save();

            } else {

                // Mencari toko berdasarkan kode undangan.
                $store = Store::where(
                    'invitation_code',
                    $request->invitation_code
                )->firstOrFail();

                // Membuat akun anggota sebagai User.
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'role' => 'user',
                ]);

                $user->store_id = $store->id;
                $user->save();
            }

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
