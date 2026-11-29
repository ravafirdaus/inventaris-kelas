<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Tampilkan halaman registrasi mahasiswa.
     */
    public function showRegistrationForm(): View
    {
        return view('auth.register');
    }

    /**
     * Proses registrasi akun mahasiswa baru.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'npm_or_nip'   => ['required', 'digits:8', 'unique:users,npm_or_nip'],
            'class_name'   => ['required', 'string', 'max:20'],
            'phone_number' => ['required', 'string', 'max:20'],
            'email'        => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'     => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required'         => 'Nama lengkap wajib diisi.',
            'npm_or_nip.required'   => 'NPM wajib diisi.',
            'npm_or_nip.digits'     => 'NPM harus terdiri dari 8 digit angka.',
            'npm_or_nip.unique'     => 'NPM ini sudah terdaftar.',
            'class_name.required'   => 'Kelas wajib diisi.',
            'phone_number.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'email.required'        => 'Email wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'email.unique'          => 'Email ini sudah terdaftar.',
            'password.required'     => 'Password wajib diisi.',
            'password.min'          => 'Password minimal 6 karakter.',
            'password.confirmed'    => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name'         => trim($validated['name']),
            'npm_or_nip'   => trim($validated['npm_or_nip']),
            'class_name'   => strtoupper(trim($validated['class_name'])),
            'phone_number' => trim($validated['phone_number']),
            'email'        => strtolower(trim($validated['email'])),
            'password'     => $validated['password'],
            'role'         => 'mahasiswa',
            'is_active'    => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('mahasiswa.dashboard')
            ->with('success', 'Registrasi berhasil! Selamat datang di Inventaris Kelas.');
    }
}
