<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Proses login — mendukung email ATAU npm_or_nip.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $login    = trim($request->input('login'));
        $password = $request->input('password');

        // Tentukan field: jika mengandung @ → email, selain itu → npm_or_nip
        $field = str_contains($login, '@') ? 'email' : 'npm_or_nip';

        $credentials = [
            $field     => $login,
            'password' => $password,
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('login', 'remember'))
                ->withErrors(['login' => 'NPM / NIP / Email atau password salah.']);
        }

        $request->session()->regenerate();

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['login' => 'Akun Anda telah dinonaktifkan.']);
        }

        return match ($user->role) {
            'mahasiswa' => redirect()->route('mahasiswa.dashboard'),
            default     => redirect()->route('sekdos.dashboard'),
        };
    }

    /**
     * Logout dan redirect ke login.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
