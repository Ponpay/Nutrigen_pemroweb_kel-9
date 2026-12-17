<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-5 stagger-item" style="animation-delay: 0.04s" :status="session('status')" />

    <!-- Heading (Clean Typographic Hierarchy, No Clutter) -->
    <div class="mb-8 stagger-item" style="animation-delay: 0.06s">
        <h1 class="text-[28px] sm:text-[30px] font-extrabold text-[#0f241e] tracking-tight leading-tight">
            Masuk ke Portal
        </h1>
        <p class="mt-2 text-sm text-[#526862] leading-relaxed">
            Gunakan email atau NIP terdaftar untuk mengakses workspace Kader Posyandu, Puskesmas, maupun Dinkes.
        </p>
    </div>

    <form method="POST" action="{{ route('login') }}" id="loginForm" class="space-y-5">
        @csrf

        <!-- Email / NIP -->
        <div class="stagger-item" style="animation-delay: 0.12s">
            <label for="email" class="block text-xs font-bold text-[#0f241e] mb-1.5">
                Email atau NIP
            </label>
            <input
                id="email"
                type="text"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="nama@nutrigen.com"
                class="modern-input w-full px-4 py-3 rounded-xl text-sm text-[#0f241e] placeholder-slate-400 outline-none"
            >
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-rose-600 font-medium" />
        </div>

        <!-- Kata Sandi -->
        <div class="stagger-item" style="animation-delay: 0.18s">
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-bold text-[#0f241e]">
                    Kata Sandi
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#059669] hover:text-[#047857] transition-colors">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>
            <div class="relative">
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan kata sandi"
                    class="modern-input w-full pl-4 pr-11 py-3 rounded-xl text-sm text-[#0f241e] placeholder-slate-400 outline-none"
                >
                <button
                    type="button"
                    id="togglePasswordBtn"
                    onclick="togglePasswordVisibility()"
                    aria-label="Tampilkan atau sembunyikan kata sandi"
                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-[#059669] transition-colors focus:outline-none"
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
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-rose-600 font-medium" />
        </div>

        <!-- Remember Session -->
        <div class="stagger-item" style="animation-delay: 0.24s">
            <label for="remember_me" class="inline-flex items-center gap-2.5 cursor-pointer group select-none">
                <span class="relative flex items-center justify-center">
                    <input id="remember_me" type="checkbox" name="remember" class="peer sr-only" checked>
                    <span class="w-4 h-4 rounded border border-slate-300 bg-white peer-checked:bg-[#059669] peer-checked:border-[#059669] transition-colors flex items-center justify-center"></span>
                    <svg class="w-2.5 h-2.5 text-white absolute opacity-0 peer-checked:opacity-100 pointer-events-none transition-opacity" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </span>
                <span class="text-xs font-medium text-[#526862] group-hover:text-[#0f241e] transition-colors">
                    Ingat sesi di perangkat ini
                </span>
            </label>
        </div>

        <!-- Solid Tactile Primary Button -->
        <div class="pt-1 stagger-item" style="animation-delay: 0.3s">
            <button
                type="submit"
                id="loginSubmitBtn"
                class="w-full py-3.5 px-5 rounded-xl font-bold text-sm text-white bg-[#059669] hover:bg-[#047857] shadow-[0_10px_24px_-8px_rgba(5,150,105,0.5)] hover:shadow-[0_14px_28px_-8px_rgba(5,150,105,0.6)] active:translate-y-[1px] transition-all duration-150 flex items-center justify-center gap-2 group"
            >
                <span id="loginBtnText">Masuk Sekarang</span>
                <svg class="w-4 h-4 transition-transform duration-150 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </button>
        </div>
    </form>

    <!-- Understated Plain Footer Notice for Portal Ibu -->
    <div class="mt-8 pt-5 border-t border-slate-100 stagger-item" style="animation-delay: 0.36s">
        <p class="text-xs text-[#526862] leading-relaxed">
            <span class="font-semibold text-[#0f241e]">Akses Orang Tua (Buku KIA):</span>
            Tidak memerlukan kata sandi. Buka tautan unik terenkripsi yang dikirim ke WhatsApp Anda setelah penimbangan di Posyandu.
        </p>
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
