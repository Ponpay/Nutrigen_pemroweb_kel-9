<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Masuk | NutriGen — Pemantauan Gizi &amp; Stunting</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo/logo-nutrigen.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --ng-ink: #0f2922;
            --ng-muted: #556b64;
            --ng-emerald: #059669;
            --ng-emerald-deep: #047857;
            --ng-jade: #0d9488;
        }

        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background: linear-gradient(135deg, #edf6f2 0%, #e1f1ea 52%, #d7ede4 100%);
            color: var(--ng-ink);
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
        }

        @keyframes slowRotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes gentleFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
        }

        @keyframes cardEnter {
            from {
                opacity: 0;
                transform: translateY(16px) scale(0.985);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .animate-slow-rotate {
            animation: slowRotate 42s linear infinite;
        }

        .animate-gentle-float {
            animation: gentleFloat 6s ease-in-out infinite;
        }

        .animate-card-enter {
            animation: cardEnter 0.55s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .auth-card {
            background-color: #ffffff;
            border-radius: 28px;
            border: 1px solid rgba(255, 255, 255, 0.95);
            box-shadow:
                0 30px 70px -20px rgba(4, 120, 87, 0.18),
                0 12px 28px -12px rgba(15, 41, 34, 0.08);
            position: relative;
            overflow: hidden;
            width: 880px;
            max-width: 100%;
            min-height: 540px;
        }

        .auth-input {
            background-color: #f6faf8;
            border: 1.5px solid #dce9e3;
            padding-top: 11px;
            padding-bottom: 11px;
            padding-left: 14px;
            padding-right: 14px;
            font-size: 13.5px;
            border-radius: 11px;
            width: 100%;
            outline: none;
            color: #0f2922;
            transition: border-color 0.18s ease, background-color 0.18s ease, box-shadow 0.18s ease;
        }

        .auth-input.has-icon-left {
            padding-left: 42px;
        }

        .auth-input.has-icon-right {
            padding-right: 42px;
        }

        .auth-input::placeholder {
            color: #90a69f;
        }

        .auth-input:hover {
            border-color: #b7d5c9;
        }

        .auth-input:focus {
            background-color: #ffffff;
            border-color: #059669;
            box-shadow: 0 0 0 4px rgba(5, 150, 105, 0.12);
        }

        .auth-btn {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: #ffffff;
            font-size: 13.5px;
            padding: 12px 24px;
            border: none;
            border-radius: 11px;
            font-weight: 700;
            letter-spacing: 0.2px;
            cursor: pointer;
            box-shadow: 0 12px 24px -10px rgba(4, 120, 87, 0.55);
            transition: transform 0.15s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }

        .auth-btn:hover {
            filter: brightness(1.05);
            transform: translateY(-1px);
            box-shadow: 0 16px 28px -10px rgba(4, 120, 87, 0.62);
        }

        .auth-btn:active {
            transform: translateY(0) scale(0.99);
        }

        .auth-btn-outline {
            background-color: rgba(255, 255, 255, 0.10);
            border: 1.5px solid rgba(255, 255, 255, 0.85);
            color: #ffffff;
            font-size: 12.5px;
            padding: 10px 30px;
            border-radius: 11px;
            font-weight: 700;
            letter-spacing: 0.3px;
            cursor: pointer;
            transition: background-color 0.2s ease, color 0.2s ease, transform 0.15s ease;
        }

        .auth-btn-outline:hover {
            background-color: #ffffff;
            color: #047857;
        }

        .auth-btn-outline:active {
            transform: scale(0.98);
        }

        .toggle-gradient {
            background: linear-gradient(150deg, #0d9488 0%, #059669 48%, #047857 100%);
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }

        /* Desktop Sliding Curved Panel Mechanics */
        @media (min-width: 768px) {
            .form-pane {
                position: absolute;
                top: 0;
                height: 100%;
                width: 50%;
                transition: all 0.62s cubic-bezier(0.65, 0, 0.35, 1);
            }

            .sign-in-pane {
                left: 0;
                z-index: 2;
            }

            .auth-card.active .sign-in-pane {
                transform: translateX(100%);
                opacity: 0;
                pointer-events: none;
            }

            .ibu-info-pane {
                left: 0;
                opacity: 0;
                z-index: 1;
                pointer-events: none;
            }

            .auth-card.active .ibu-info-pane {
                transform: translateX(100%);
                opacity: 1;
                z-index: 5;
                pointer-events: auto;
                animation: showPane 0.62s;
            }

            @keyframes showPane {
                0%, 49.99% {
                    opacity: 0;
                    z-index: 1;
                }
                50%, 100% {
                    opacity: 1;
                    z-index: 5;
                }
            }

            .toggle-container {
                position: absolute;
                top: 0;
                left: 50%;
                width: 50%;
                height: 100%;
                overflow: hidden;
                transition: all 0.62s cubic-bezier(0.65, 0, 0.35, 1);
                border-radius: 150px 0 0 100px;
                z-index: 20;
            }

            .auth-card.active .toggle-container {
                transform: translateX(-100%);
                border-radius: 0 150px 100px 0;
            }

            .toggle-gradient {
                left: -100%;
                height: 100%;
                width: 200%;
                transform: translateX(0);
                transition: all 0.62s cubic-bezier(0.65, 0, 0.35, 1);
            }

            .auth-card.active .toggle-gradient {
                transform: translateX(50%);
            }

            .toggle-panel {
                position: absolute;
                width: 50%;
                height: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-direction: column;
                padding: 0 42px;
                text-align: center;
                top: 0;
                transform: translateX(0);
                transition: all 0.62s cubic-bezier(0.65, 0, 0.35, 1);
            }

            .toggle-left {
                transform: translateX(-200%);
            }

            .auth-card.active .toggle-left {
                transform: translateX(0);
            }

            .toggle-right {
                right: 0;
                transform: translateX(0);
            }

            .auth-card.active .toggle-right {
                transform: translateX(200%);
            }
        }

        @media (max-width: 767px) {
            .auth-card.active .sign-in-pane,
            .auth-card.active .toggle-right {
                display: none;
            }
            .auth-card.active .ibu-info-pane,
            .auth-card.active .toggle-left {
                display: flex;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-slow-rotate,
            .animate-gentle-float,
            .animate-card-enter {
                animation: none !important;
            }
        }
    </style>
</head>
<body class="antialiased relative flex flex-col items-center justify-center p-4 sm:p-6">

    <!-- Architectural Sweeping Botanical Contour SVG Background (Clean, Studio-Crafted, Zero Clutter) -->
    <svg class="fixed inset-0 w-full h-full pointer-events-none select-none" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" fill="none" aria-hidden="true">
        <defs>
            <radialGradient id="bgGlowA" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(180 140) rotate(45) scale(520)">
                <stop stop-color="#10b981" stop-opacity="0.16"/>
                <stop offset="1" stop-color="#10b981" stop-opacity="0"/>
            </radialGradient>
            <radialGradient id="bgGlowB" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(1280 780) rotate(45) scale(560)">
                <stop stop-color="#0d9488" stop-opacity="0.18"/>
                <stop offset="1" stop-color="#0d9488" stop-opacity="0"/>
            </radialGradient>
        </defs>
        <rect width="1440" height="900" fill="url(#bgGlowA)"/>
        <rect width="1440" height="900" fill="url(#bgGlowB)"/>

        <!-- Top-Left Organic Contour Arcs -->
        <circle cx="90" cy="110" r="240" stroke="#059669" stroke-opacity="0.09" stroke-width="1.2"/>
        <circle cx="90" cy="110" r="330" stroke="#059669" stroke-opacity="0.06" stroke-width="1.2"/>
        <circle cx="90" cy="110" r="420" stroke="#0d9488" stroke-opacity="0.045" stroke-width="1.2"/>

        <!-- Bottom-Right Organic Contour Arcs -->
        <circle cx="1360" cy="820" r="260" stroke="#047857" stroke-opacity="0.09" stroke-width="1.2"/>
        <circle cx="1360" cy="820" r="360" stroke="#059669" stroke-opacity="0.06" stroke-width="1.2"/>
        <circle cx="1360" cy="820" r="460" stroke="#0d9488" stroke-opacity="0.045" stroke-width="1.2"/>

        <!-- Subtle Botanical Wave Ribbon Across Viewport -->
        <path d="M-80 650 C 260 540, 480 760, 820 640 C 1100 540, 1280 420, 1520 470" stroke="#059669" stroke-opacity="0.08" stroke-width="1.5"/>
        <path d="M-80 680 C 260 570, 480 790, 820 670 C 1100 570, 1280 450, 1520 500" stroke="#0d9488" stroke-opacity="0.05" stroke-width="1.5"/>
    </svg>

    <!-- Minimal Harmonious Top Bar -->
    <div class="relative z-10 w-full max-w-[880px] flex items-center justify-between mb-4 px-1">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 text-sm font-extrabold tracking-tight text-[#0f2922] hover:text-[#059669] transition-colors">
            <span class="w-8 h-8 rounded-xl bg-white shadow-sm border border-emerald-100 flex items-center justify-center p-1.5">
                <img src="{{ asset('images/logo/logo-nutrigen.png') }}" alt="NutriGen" class="w-full h-full object-contain">
            </span>
            <span>NutriGen</span>
        </a>

        <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white/80 hover:bg-white border border-emerald-200/70 text-xs font-semibold text-[#0f2922] hover:text-[#059669] shadow-sm transition-all">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Beranda
        </a>
    </div>

    <!-- Main Curved Split Card -->
    <div class="auth-card animate-card-enter relative z-10" id="authCard">

        <!-- Left Primary Form Pane -->
        <div class="form-pane sign-in-pane bg-white flex flex-col items-center justify-center px-8 py-10 md:px-11">
            <div class="w-full max-w-[340px]">
                {{ $slot }}
            </div>
        </div>

        @if (isset($secondaryPane))
            <!-- Secondary Sliding Info Pane (Portal Ibu / Buku KIA) -->
            <div class="form-pane ibu-info-pane hidden md:flex flex-col items-center justify-center bg-white px-8 py-10 md:px-11 text-center">
                <div class="w-full max-w-[340px]">
                    {{ $secondaryPane }}
                </div>
            </div>
        @endif

        <!-- Signature Curved Jade-Emerald Overlay Panel -->
        <div class="toggle-container md:block">
            <div class="toggle-gradient text-white py-10 px-7 md:p-0">
                <!-- Bespoke Geometric Line-Art Ornaments Inside Curved Panel -->
                <svg class="absolute inset-0 w-full h-full pointer-events-none select-none opacity-25" viewBox="0 0 800 540" preserveAspectRatio="xMidYMid slice" fill="none" aria-hidden="true">
                    <circle cx="720" cy="80" r="180" stroke="#ffffff" stroke-width="1"/>
                    <circle cx="720" cy="80" r="240" stroke="#ffffff" stroke-width="1" stroke-dasharray="6 8"/>
                    <circle cx="80" cy="480" r="170" stroke="#ffffff" stroke-width="1"/>
                    <circle cx="420" cy="520" r="190" stroke="#ffffff" stroke-opacity="0.6" stroke-width="1"/>
                    <path d="M 0 380 C 180 320, 320 430, 520 350 C 660 295, 730 330, 820 290" stroke="#ffffff" stroke-opacity="0.45" stroke-width="1.2"/>
                </svg>

                @if (isset($secondaryPane))
                    <!-- Slid-Left Overlay (Shown when Portal Ibu Info is Active) -->
                    <div class="toggle-panel toggle-left hidden md:flex flex-col items-center justify-center text-center">
                        <!-- Custom Clean Emblem -->
                        <div class="relative w-24 h-24 flex items-center justify-center mb-6 animate-gentle-float">
                            <svg class="w-24 h-24 text-white/30 animate-slow-rotate" viewBox="0 0 96 96" fill="none">
                                <circle cx="48" cy="48" r="44" stroke="currentColor" stroke-width="1.2" stroke-dasharray="5 6"/>
                                <circle cx="48" cy="48" r="34" stroke="currentColor" stroke-width="1"/>
                            </svg>
                            <div class="absolute w-14 h-14 rounded-2xl bg-white text-[#059669] shadow-xl flex items-center justify-center">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                                </svg>
                            </div>
                        </div>

                        <h2 class="text-[26px] font-extrabold tracking-tight text-white mb-2.5">
                            Halo, Petugas!
                        </h2>
                        <p class="text-[13.5px] leading-relaxed text-emerald-50/95 mb-7 max-w-[270px]">
                            Kembali masuk menggunakan email atau NIP untuk membuka workspace Kader, Puskesmas, maupun Dinkes.
                        </p>
                        <button type="button" class="auth-btn-outline" id="showLoginBtn">
                            Masuk Petugas
                        </button>
                    </div>
                @endif

                <!-- Default Right Curved Panel with Signature Botanical Orbit Crest -->
                <div class="toggle-panel toggle-right flex flex-col items-center justify-center text-center">
                    <!-- Signature Minimal Kinetic Emblem (Brand Crest + Botanical Orbit) -->
                    <div class="relative w-28 h-28 flex items-center justify-center mb-6 animate-gentle-float">
                        <svg class="w-28 h-28 text-white/35 animate-slow-rotate" viewBox="0 0 112 112" fill="none">
                            <circle cx="56" cy="56" r="52" stroke="currentColor" stroke-width="1.2" stroke-dasharray="6 7"/>
                            <circle cx="56" cy="56" r="40" stroke="currentColor" stroke-width="1"/>
                            <circle cx="56" cy="4" r="3" fill="#ffffff"/>
                            <circle cx="96" cy="56" r="2.2" fill="#ffffff" fill-opacity="0.7"/>
                        </svg>
                        <div class="absolute w-16 h-16 rounded-2xl bg-white shadow-xl shadow-emerald-950/20 flex items-center justify-center p-3">
                            <img src="{{ asset('images/logo/logo-nutrigen.png') }}" alt="NutriGen" class="w-full h-full object-contain">
                        </div>
                    </div>

                    <h2 class="text-[27px] font-extrabold tracking-tight text-white mb-2.5">
                        Halo, Sahabat Gizi!
                    </h2>
                    <p class="text-[13.5px] leading-relaxed text-emerald-50/95 mb-7 max-w-[270px]">
                        @if (isset($secondaryPane))
                            Pantau tumbuh kembang balita lebih praktis. Orang tua mengakses Buku KIA langsung lewat tautan WhatsApp tanpa sandi.
                        @else
                            Sistem pemantauan gizi balita terintegrasi standar antropometri WHO untuk Posyandu &amp; Puskesmas.
                        @endif
                    </p>
                    @if (isset($secondaryPane))
                        <button type="button" class="auth-btn-outline" id="showIbuInfoBtn">
                            Info Portal Ibu
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="auth-btn-outline inline-block">
                            Halaman Masuk
                        </a>
                    @endif
                </div>
            </div>
        </div>

    </div>

    <script>
        (function () {
            const authCard = document.getElementById('authCard');
            const showIbuInfoBtn = document.getElementById('showIbuInfoBtn');
            const showLoginBtn = document.getElementById('showLoginBtn');

            if (authCard && showIbuInfoBtn && showLoginBtn) {
                showIbuInfoBtn.addEventListener('click', function () {
                    authCard.classList.add('active');
                });
                showLoginBtn.addEventListener('click', function () {
                    authCard.classList.remove('active');
                });
            }
        })();
    </script>
</body>
</html>
