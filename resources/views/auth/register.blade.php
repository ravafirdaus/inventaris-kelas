<!DOCTYPE html>
<html lang="id" class="min-h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Mahasiswa — Inventaris Kelas Universitas Gunadarma</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-50 flex flex-col items-center justify-center p-4 py-8">

    <div class="w-full max-w-lg">

        {{-- Header Branding --}}
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center h-14 w-14 rounded-2xl bg-primary-700 shadow-lg mb-3">
                <svg class="w-7 h-7 text-amber-400" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-slate-900">Daftar Akun Mahasiswa</h1>
            <p class="text-slate-500 text-sm mt-1">Inventaris Kelas — Universitas Gunadarma</p>
        </div>

        {{-- Register Card --}}
        <div class="card p-6 sm:p-8">
            <form method="POST" action="{{ route('register') }}" x-data="{ showPass: false, showConfirm: false }">
                @csrf

                <div class="space-y-4">
                    {{-- Nama Lengkap --}}
                    <div>
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                               placeholder="Contoh: Rava Pratama"
                               required autofocus
                               class="form-input {{ $errors->has('name') ? 'border-rose-400 focus:ring-rose-400' : '' }}">
                        @error('name')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- NPM & Kelas --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="npm_or_nip" class="form-label">NPM (8 Digit)</label>
                            <input type="text" id="npm_or_nip" name="npm_or_nip" value="{{ old('npm_or_nip') }}"
                                   placeholder="50421001"
                                   maxlength="8" inputmode="numeric" required
                                   class="form-input font-mono {{ $errors->has('npm_or_nip') ? 'border-rose-400 focus:ring-rose-400' : '' }}">
                            @error('npm_or_nip')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="class_name" class="form-label">Kelas</label>
                            <input type="text" id="class_name" name="class_name" value="{{ old('class_name') }}"
                                   placeholder="3KA01"
                                   oninput="this.value = this.value.toUpperCase()"
                                   required
                                   class="form-input uppercase {{ $errors->has('class_name') ? 'border-rose-400 focus:ring-rose-400' : '' }}">
                            @error('class_name')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- No HP & Email --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="phone_number" class="form-label">Nomor HP / WhatsApp</label>
                            <input type="text" id="phone_number" name="phone_number" value="{{ old('phone_number') }}"
                                   placeholder="081234567890"
                                   inputmode="tel" required
                                   class="form-input {{ $errors->has('phone_number') ? 'border-rose-400 focus:ring-rose-400' : '' }}">
                            @error('phone_number')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   placeholder="nama@student.gunadarma.ac.id"
                                   required
                                   class="form-input {{ $errors->has('email') ? 'border-rose-400 focus:ring-rose-400' : '' }}">
                            @error('email')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Password & Konfirmasi Password --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="form-label">Password <span class="text-xs text-slate-400 font-normal">(min. 6 karakter)</span></label>
                            <div class="relative">
                                <input :type="showPass ? 'text' : 'password'" id="password" name="password"
                                       placeholder="••••••" required
                                       class="form-input pr-10 {{ $errors->has('password') ? 'border-rose-400 focus:ring-rose-400' : '' }}">
                                <button type="button" @click="showPass = !showPass"
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                                    <svg x-show="!showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <svg x-show="showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                            <div class="relative">
                                <input :type="showConfirm ? 'text' : 'password'" id="password_confirmation" name="password_confirmation"
                                       placeholder="••••••" required
                                       class="form-input pr-10">
                                <button type="button" @click="showConfirm = !showConfirm"
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                                    <svg x-show="!showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <svg x-show="showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full justify-center py-3 text-base mt-6">
                    Daftar & Masuk
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                <p class="text-sm text-slate-600">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-primary-700 hover:text-primary-800 hover:underline">
                        Masuk di sini
                    </a>
                </p>
            </div>
        </div>

        <p class="text-center text-xs text-slate-400 mt-6">
            &copy; {{ date('Y') }} Universitas Gunadarma — Sistem Inventaris Kelas
        </p>
    </div>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
