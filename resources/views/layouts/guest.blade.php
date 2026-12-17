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
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', ui-sans-serif, system-ui, sans-serif;
            background-color: #e6ecea;
            background: linear-gradient(to right, #e5eae8, #cceee3);
            min-height: 100vh;
            margin: 0;
        }

        .auth-card {
            background-color: #ffffff;
            border-radius: 30px;
            box-shadow: 0 20px 50px rgba(15, 36, 30, 0.16);
            position: relative;
            overflow: hidden;
            width: 820px;
            max-width: 100%;
            min-height: 500px;
        }

        .auth-input {
            background-color: #eeeeee;
            border: 1.5px solid transparent;
            padding: 11px 15px;
            font-size: 13px;
            border-radius: 8px;
            width: 100%;
            outline: none;
            color: #1e293b;
            transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }

        .auth-input:focus {
            background-color: #f8faf9;
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12);
        }

        .auth-btn {
            background-color: #059669;
            color: #ffffff;
            font-size: 12px;
            padding: 11px 44px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
        }

        .auth-btn:hover {
            background-color: #047857;
            box-shadow: 0 8px 20px -6px rgba(5, 150, 105, 0.55);
        }

        .auth-btn:active {
            transform: scale(0.98);
        }

        .auth-btn-outline {
            background-color: transparent;
            border: 1.5px solid #ffffff;
            color: #ffffff;
            font-size: 12px;
            padding: 10px 36px;
            border-radius: 8px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.15s ease;
        }

        .auth-btn-outline:hover {
            background-color: rgba(255, 255, 255, 0.16);
        }

        .auth-btn-outline:active {
            transform: scale(0.98);
        }

        /* Desktop Sliding Curved Panel Mechanics */
        @media (min-width: 768px) {
            .form-pane {
                position: absolute;
                top: 0;
                height: 100%;
                width: 50%;
                transition: all 0.6s ease-in-out;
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
                animation: showPane 0.6s;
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
                transition: all 0.6s ease-in-out;
                border-radius: 150px 0 0 100px;
                z-index: 20;
            }

            .auth-card.active .toggle-container {
                transform: translateX(-100%);
                border-radius: 0 150px 100px 0;
            }

            .toggle-gradient {
                background-color: #059669;
                background: linear-gradient(135deg, #10b981 0%, #059669 52%, #0f766e 100%);
                color: #ffffff;
                position: relative;
                left: -100%;
                height: 100%;
                width: 200%;
                transform: translateX(0);
                transition: all 0.6s ease-in-out;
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
                padding: 0 36px;
                text-align: center;
                top: 0;
                transform: translateX(0);
                transition: all 0.6s ease-in-out;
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
    </style>
</head>
<body class="antialiased flex flex-col items-center justify-center p-4 sm:p-6">

    <!-- Subtle Back Home Bar -->
    <div class="w-full max-w-[820px] flex items-center justify-between mb-4 px-1">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 hover:text-emerald-700 transition-colors">
            <img src="{{ asset('images/logo/logo-nutrigen.png') }}" alt="NutriGen" class="w-6 h-6 object-contain">
            <span>NutriGen</span>
        </a>
        <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-emerald-700 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Beranda
        </a>
    </div>

    <!-- Main Curved Split Card -->
    <div class="auth-card" id="authCard">

        <!-- Left Primary Form Pane -->
        <div class="form-pane sign-in-pane bg-white flex flex-col items-center justify-center px-8 py-10 md:px-10">
            <div class="w-full max-w-[310px]">
                {{ $slot }}
            </div>
        </div>

        @if (isset($secondaryPane))
            <!-- Secondary Sliding Info Pane (Portal Ibu / Buku KIA) -->
            <div class="form-pane ibu-info-pane hidden md:flex flex-col items-center justify-center bg-white px-10 py-10 text-center">
                <div class="w-full max-w-[310px]">
                    {{ $secondaryPane }}
                </div>
            </div>
        @endif

        <!-- Signature Curved Emerald-Teal Overlay Panel -->
        <div class="toggle-container md:block">
            <div class="toggle-gradient bg-gradient-to-br from-emerald-500 via-emerald-600 to-teal-700 text-white py-9 px-7 md:p-0">
                @if (isset($secondaryPane))
                    <!-- Slid-Left Overlay (Shown when Portal Ibu Info is Active) -->
                    <div class="toggle-panel toggle-left hidden md:flex flex-col items-center justify-center text-center">
                        <h2 class="text-[26px] font-extrabold tracking-tight text-white mb-2.5">
                            Halo, Petugas!
                        </h2>
                        <p class="text-[13px] leading-relaxed text-emerald-50/95 mb-6 max-w-[260px]">
                            Masuk menggunakan email atau NIP akun Kader Posyandu, Puskesmas, maupun Super Admin Anda.
                        </p>
                        <button type="button" class="auth-btn-outline" id="showLoginBtn">
                            Masuk Petugas
                        </button>
                    </div>
                @endif

                <!-- Default Right Curved Panel -->
                <div class="toggle-panel toggle-right flex flex-col items-center justify-center text-center">
                    <div class="w-12 h-12 rounded-2xl bg-white shadow-md flex items-center justify-center p-2 mb-4">
                        <img src="{{ asset('images/logo/logo-nutrigen.png') }}" alt="NutriGen" class="w-full h-full object-contain">
                    </div>
                    <h2 class="text-[26px] font-extrabold tracking-tight text-white mb-2.5">
                        Halo, Sahabat Gizi!
                    </h2>
                    <p class="text-[13px] leading-relaxed text-emerald-50/95 mb-6 max-w-[260px]">
                        @if (isset($secondaryPane))
                            Orang tua balita tidak perlu kata sandi untuk memantau grafik tumbuh kembang di Buku KIA Digital.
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
