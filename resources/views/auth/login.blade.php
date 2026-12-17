<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-5 stagger-item" style="animation-delay: 0.05s" :status="session('status')" />

    <!-- Header -->
    <div class="mb-7 stagger-item" style="animation-delay: 0.08s">
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/80 text-[11px] font-semibold text-emerald-700 mb-3">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
            Akses Petugas &amp; Pengelola
        </span>
        <h1 class="text-2xl sm:text-[28px] font-extrabold text-slate-800 tracking-tight leading-tight">
            Selamat Datang Kembali
        </h1>
        <p class="mt-1.5 text-sm text-slate-500">
            Masuk dengan email atau kredensial akun NutriGen Anda.
        </p>
    </div>

    <form method="POST" action="{{ route('login') }}" id="loginForm" class="space-y-4">
        @csrf

        <!-- Email / Username -->
        <div class="stagger-item" style="animation-delay: 0.14s">
            <label for="email" class="block text-xs font-bold text-slate-700 tracking-wide mb-1.5">
                Email atau NIP
            </label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </span>
                <input
                    id="email"
                    type="text"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="nama@nutrigen.id"
                    class="modern-input w-full pl-10 pr-4 py-3 rounded-xl text-sm text-slate-800 placeholder-slate-400 outline-none"
                >
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-rose-500 font-medium" />
        </div>

        <!-- Kata Sandi -->
        <div class="stagger-item" style="animation-delay: 0.2s">
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-bold text-slate-700 tracking-wide">
                    Kata Sandi
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-teal-600 hover:text-emerald-600 transition-colors">
                        Lupa sandi?
                    </a>
                @endif
            </div>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </span>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan kata sandi"
                    class="modern-input w-full pl-10 pr-11 py-3 rounded-xl text-sm text-slate-800 placeholder-slate-400 outline-none"
                >
                <button
                    type="button"
                    id="togglePasswordBtn"
                    onclick="togglePasswordVisibility()"
                    aria-label="Tampilkan atau sembunyikan kata sandi"
                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-teal-600 transition-colors focus:outline-none"
                >
                    <svg id="eye-icon-open" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg id="eye-icon-closed" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-rose-500 font-medium" />
        </div>

        <!-- Remember Session -->
        <div class="pt-1 stagger-item" style="animation-delay: 0.26s">
            <label for="remember_me" class="inline-flex items-center gap-2.5 cursor-pointer group select-none">
                <span class="relative flex items-center justify-center">
                    <input id="remember_me" type="checkbox" name="remember" class="peer sr-only" checked>
                    <span class="w-4 h-4 rounded-md border border-slate-300 bg-slate-50 peer-checked:bg-emerald-500 peer-checked:border-emerald-500 transition-colors flex items-center justify-center"></span>
                    <svg class="w-2.5 h-2.5 text-white absolute opacity-0 peer-checked:opacity-100 pointer-events-none transition-opacity" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </span>
                <span class="text-xs font-medium text-slate-600 group-hover:text-slate-800 transition-colors">
                    Ingat sesi login pada perangkat ini
                </span>
            </label>
        </div>

        <!-- Primary Submit Button -->
        <div class="pt-2 stagger-item" style="animation-delay: 0.32s">
            <button
                type="submit"
                id="loginSubmitBtn"
                class="w-full py-3.5 px-6 rounded-xl font-bold text-sm text-white bg-gradient-to-r from-emerald-500 via-teal-500 to-cyan-600 shadow-lg shadow-emerald-500/25 hover:shadow-xl hover:shadow-teal-500/30 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 flex items-center justify-center gap-2 group"
            >
                <span id="loginBtnText">Masuk ke Portal</span>
                <svg id="loginBtnArrow" class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </button>
        </div>
    </form>

    <!-- Portal Ibu Helper Notice -->
    <div class="mt-6 pt-5 border-t border-slate-100 stagger-item" style="animation-delay: 0.38s">
        <div class="flex items-start gap-3 p-3.5 rounded-xl bg-gradient-to-r from-emerald-50/80 to-cyan-50/80 border border-teal-100">
            <span class="w-8 h-8 rounded-lg bg-white text-teal-600 shadow-sm flex items-center justify-center shrink-0 mt-0.5">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </span>
            <p class="text-xs text-slate-600 leading-relaxed">
                <strong class="font-semibold text-slate-800">Untuk Orang Tua (Buku KIA):</strong> Portal Ibu diakses langsung melalui tautan unik terenkripsi yang dikirim ke WhatsApp Anda — tanpa perlu kata sandi.
            </p>
        </div>
    </div>

    <script>
        function togglePasswordVisibility() {
            const input = document.getElementById('password');
            const eyeOpen = document.getElementById('eye-icon-open');
            const eyeClosed = document.getElementById('eye-icon-closed');

            if (input.type === 'password') {
                input.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            } else {
                input.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            }
        }

        document.getElementById('loginForm')?.addEventListener('submit', function () {
            const btn = document.getElementById('loginSubmitBtn');
            const text = document.getElementById('loginBtnText');
            if (btn && text) {
                btn.disabled = true;
                btn.classList.add('opacity-80', 'cursor-wait');
                text.textContent = 'Memproses...';
            }
        });
    </script>
</x-guest-layout>
