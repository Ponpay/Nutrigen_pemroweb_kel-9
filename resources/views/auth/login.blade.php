<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Clean, Confident Header -->
    <div class="mb-7">
        <h1 class="text-[28px] font-extrabold text-[#0f2922] tracking-tight leading-tight">
            Masuk ke Portal
        </h1>
        <p class="mt-1.5 text-[13px] text-[#556b64] leading-relaxed">
            Akses terpadu untuk Kader Posyandu, Ahli Gizi Puskesmas, dan Dinkes.
        </p>
    </div>

    <form method="POST" action="{{ route('login') }}" id="loginForm" class="space-y-4">
        @csrf

        <!-- Email / NIP -->
        <div>
            <label for="email" class="block text-xs font-bold text-[#0f2922] mb-1.5">
                Email atau NIP
            </label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#7b948c]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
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
                    placeholder="nama@nutrigen.com"
                    class="auth-input has-icon-left"
                >
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-rose-600 font-medium" />
        </div>

        <!-- Kata Sandi -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-bold text-[#0f2922]">
                    Kata Sandi
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#059669] hover:text-[#047857] transition-colors">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#7b948c]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                    </svg>
                </span>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan kata sandi"
                    class="auth-input has-icon-left has-icon-right"
                >
                <button
                    type="button"
                    id="togglePasswordBtn"
                    onclick="togglePasswordVisibility()"
                    aria-label="Tampilkan atau sembunyikan kata sandi"
                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#7b948c] hover:text-[#059669] transition-colors focus:outline-none"
                >
                    <svg id="eye-icon-open" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg id="eye-icon-closed" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-rose-600 font-medium" />
        </div>

        <!-- Remember Me -->
        <div class="pt-0.5">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer select-none group">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-[#c5dad1] text-[#059669] focus:ring-[#059669] w-4 h-4" checked>
                <span class="text-xs font-medium text-[#556b64] group-hover:text-[#0f2922] transition-colors">
                    Ingat sesi login di perangkat ini
                </span>
            </label>
        </div>

        <!-- Full-Width Tactile Submit Button -->
        <div class="pt-2">
            <button type="submit" id="loginSubmitBtn" class="auth-btn w-full inline-flex items-center justify-center gap-2 group">
                <span id="loginBtnText">Masuk ke Portal</span>
                <svg class="w-4 h-4 transition-transform duration-150 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </button>
        </div>
    </form>

    <!-- Secondary Sliding Pane for Orang Tua / Portal Ibu -->
    <x-slot:secondaryPane>
        <div class="flex flex-col items-center text-center">
            <div class="w-12 h-12 rounded-2xl bg-[#edf6f2] border border-[#d4e9e0] text-[#059669] flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"/>
                </svg>
            </div>
            <h2 class="text-[24px] font-extrabold text-[#0f2922] tracking-tight mb-2">
                Portal Ibu (Buku KIA)
            </h2>
            <p class="text-[13px] text-[#556b64] leading-relaxed mb-5">
                Orang tua balita tidak memerlukan kata sandi. Buka tautan unik terenkripsi yang dikirim ke WhatsApp Anda setelah penimbangan di Posyandu.
            </p>
            <div class="w-full rounded-xl bg-[#f6faf8] border border-[#dce9e3] p-4 text-left text-[12.5px] text-[#496059] space-y-2 mb-6">
                <p><strong class="text-[#0f2922]">1.</strong> Kunjungi Posyandu sesuai jadwal</p>
                <p><strong class="text-[#0f2922]">2.</strong> Kader mencatat pengukuran balita</p>
                <p><strong class="text-[#0f2922]">3.</strong> Klik tautan WhatsApp untuk grafik &amp; saran gizi</p>
            </div>
            <a href="{{ url('/') }}" class="auth-btn w-full inline-flex items-center justify-center">
                Kembali ke Beranda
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
                btn.style.opacity = '0.82';
                text.textContent = 'Memproses...';
            }
        });
    </script>
</x-guest-layout>
