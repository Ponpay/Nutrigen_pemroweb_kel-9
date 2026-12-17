<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-3 text-center" :status="session('status')" />

    <div class="text-center mb-5">
        <div class="inline-flex items-center justify-center w-11 h-11 rounded-2xl bg-emerald-50 border border-emerald-100 mb-2.5 shadow-xs">
            <img src="{{ asset('images/logo/logo-nutrigen.png') }}" alt="NutriGen" class="w-6 h-6 object-contain">
        </div>
        <h1 class="text-[28px] font-extrabold text-slate-900 tracking-tight">
            Masuk
        </h1>

        <!-- 3 Portal Role Badges (Clean Harmonious Icons) -->
        <div class="flex items-center justify-center gap-2.5 my-3">
            <span title="Portal Kader Posyandu" class="w-9 h-9 rounded-xl border border-emerald-100 bg-emerald-50/60 flex items-center justify-center text-emerald-600 shadow-xs">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </span>
            <span title="Portal Ahli Gizi Puskesmas" class="w-9 h-9 rounded-xl border border-teal-100 bg-teal-50/60 flex items-center justify-center text-teal-600 shadow-xs">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                </svg>
            </span>
            <span title="Super Admin Dinkes" class="w-9 h-9 rounded-xl border border-cyan-100 bg-cyan-50/60 flex items-center justify-center text-cyan-600 shadow-xs">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </span>
        </div>

        <p class="text-[12px] text-slate-500 font-medium">
            atau gunakan email dan kata sandi akun Anda
        </p>
    </div>

    <form method="POST" action="{{ route('login') }}" id="loginForm" class="flex flex-col items-center">
        @csrf

        <!-- Email Input -->
        <div class="w-full mb-3">
            <input
                id="email"
                type="text"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="Email atau NIP"
                class="auth-input"
            >
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-[11px] text-rose-600 font-medium text-left" />
        </div>

        <!-- Password Input with Show/Hide -->
        <div class="w-full mb-3 relative">
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Kata Sandi"
                class="auth-input pr-10"
            >
            <button
                type="button"
                id="togglePasswordBtn"
                onclick="togglePasswordVisibility()"
                aria-label="Tampilkan atau sembunyikan kata sandi"
                class="absolute right-3 top-2.5 text-slate-400 hover:text-emerald-600 transition-colors focus:outline-none"
            >
                <svg id="eye-icon-open" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                <svg id="eye-icon-closed" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                </svg>
            </button>
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-[11px] text-rose-600 font-medium text-left" />
        </div>

        <!-- Remember + Forgot Password -->
        <div class="w-full flex items-center justify-between text-[12px] text-slate-600 mt-1 mb-5">
            <label for="remember_me" class="inline-flex items-center gap-1.5 cursor-pointer select-none">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 w-3.5 h-3.5" checked>
                <span>Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="font-medium text-slate-600 hover:text-emerald-700 transition-colors">
                    Lupa Kata Sandi?
                </a>
            @endif
        </div>

        <!-- Primary Action Button -->
        <button type="submit" id="loginSubmitBtn" class="auth-btn">
            <span id="loginBtnText">Masuk</span>
        </button>
    </form>

    <!-- Secondary Sliding Pane for Orang Tua / Portal Ibu -->
    <x-slot:secondaryPane>
        <div class="flex flex-col items-center text-center">
            <span class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
            </span>
            <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight mb-2">
                Portal Ibu (Buku KIA)
            </h2>
            <p class="text-[13px] text-slate-600 leading-relaxed mb-5">
                Orang tua balita tidak perlu membuat akun atau kata sandi. Cukup klik tautan unik terenkripsi yang dikirim kader ke WhatsApp Anda setelah penimbangan.
            </p>
            <div class="w-full rounded-xl bg-[#f3f6f5] border border-slate-200/80 p-3.5 text-left text-[12px] text-slate-600 space-y-1.5 mb-6">
                <p><strong class="text-slate-800">1.</strong> Kunjungi jadwal Posyandu terdekat</p>
                <p><strong class="text-slate-800">2.</strong> Kader mencatat hasil ukur balita</p>
                <p><strong class="text-slate-800">3.</strong> Buka tautan pribadi untuk grafik &amp; resep gizi</p>
            </div>
            <a href="{{ url('/') }}" class="auth-btn inline-block">
                Lihat Beranda
            </a>
        </div>
    </x-slot:secondaryPane>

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
                btn.style.opacity = '0.8';
                text.textContent = 'Memproses...';
            }
        });
    </script>
</x-guest-layout>
