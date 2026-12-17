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
        :root {
            --ng-ink: #0f241e;
            --ng-muted: #526862;
            --ng-emerald: #059669;
            --ng-emerald-hover: #047857;
            --ng-canvas: #eef7f4;
        }

        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background-color: #ffffff;
            color: var(--ng-ink);
        }

        .visual-stage {
            background-color: #edf7f4;
            background-image:
                radial-gradient(circle at 18% 20%, rgba(16, 185, 129, 0.16) 0%, transparent 48%),
                radial-gradient(circle at 86% 18%, rgba(56, 189, 248, 0.16) 0%, transparent 45%),
                radial-gradient(circle at 75% 85%, rgba(251, 191, 36, 0.13) 0%, transparent 44%);
        }

        .ruler-ticks {
            background-image: repeating-linear-gradient(
                to bottom,
                rgba(15, 36, 30, 0.13) 0px,
                rgba(15, 36, 30, 0.13) 1px,
                transparent 1px,
                transparent 14px
            );
        }

        .modern-input {
            background-color: #f8faf9;
            border: 1px solid #dce5e2;
            transition: border-color 0.18s ease, background-color 0.18s ease, box-shadow 0.18s ease;
        }

        .modern-input:hover {
            border-color: #b9cbc5;
        }

        .modern-input:focus {
            background-color: #ffffff;
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12);
        }

        @keyframes fadeSlide {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stagger-item {
            opacity: 0;
            animation: fadeSlide 0.45s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .curve-line {
            transition: d 0.48s cubic-bezier(0.22, 1, 0.36, 1), stroke 0.32s ease;
        }

        .curve-node {
            transition: cx 0.48s cubic-bezier(0.22, 1, 0.36, 1), cy 0.48s cubic-bezier(0.22, 1, 0.36, 1), stroke 0.32s ease, fill 0.32s ease;
        }

        .stage-tab[aria-selected="true"] {
            background-color: #059669;
            color: #ffffff;
            border-color: #059669;
            box-shadow: 0 6px 18px -6px rgba(5, 150, 105, 0.45);
        }

        @media (prefers-reduced-motion: reduce) {
            .stagger-item {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>
</head>
<body class="antialiased min-h-screen">

    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">

        <!-- Left Pane: Crisp White Authentication Workspace -->
        <div class="lg:col-span-5 xl:col-span-5 bg-white flex flex-col justify-between px-6 py-7 sm:px-12 lg:px-14 xl:px-16">
            <!-- Top Navigation Bar -->
            <div class="flex items-center justify-between gap-4">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 group">
                    <img src="{{ asset('images/logo/logo-nutrigen.png') }}" alt="NutriGen" class="w-8 h-8 object-contain transition-transform duration-200 group-hover:scale-105">
                    <span class="text-lg font-extrabold tracking-tight text-[#0f241e]">NutriGen</span>
                </a>

                <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#526862] hover:text-[#059669] transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali
                </a>
            </div>

            <!-- Centered Form Slot -->
            <div class="w-full max-w-[390px] mx-auto my-10 lg:my-auto py-4">
                {{ $slot }}
            </div>

            <!-- Subtle Grounded Footer -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-[11px] text-[#526862]">
                <span>Sistem Pemantauan Gizi Balita</span>
                <span class="font-semibold text-[#0f241e]">v2.0</span>
            </div>
        </div>

        <!-- Right Pane: Creative Visual Showcase (Posyandu Stadiometer & WHO Growth Canvas) -->
        <div class="hidden lg:flex lg:col-span-7 xl:col-span-7 visual-stage relative overflow-hidden flex-col justify-between p-10 xl:p-14 border-l border-[#dceae5]">

            <!-- Posyandu Stadiometer Measurement Scale (Right Edge Craft Detail) -->
            <div class="absolute right-0 top-12 bottom-12 w-7 ruler-ticks pointer-events-none opacity-80 flex flex-col justify-between items-end pr-2 text-[10px] font-semibold text-[#526862]/65 tabular-nums">
                <span>110</span>
                <span>95</span>
                <span>80</span>
                <span>65</span>
                <span>50</span>
            </div>

            <!-- Soft Geometric Background Shapes (Luminous Pastel Harmony) -->
            <div class="absolute -top-20 -right-16 w-80 h-80 rounded-full bg-emerald-200/35 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 left-10 w-80 h-80 rounded-full bg-sky-200/35 blur-3xl pointer-events-none"></div>

            <!-- Top Editorial Statement -->
            <div class="relative z-10 max-w-xl">
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#059669] mb-3">
                    Integrasi Posyandu &amp; Puskesmas
                </p>
                <h2 class="text-3xl xl:text-[36px] font-extrabold text-[#0f241e] tracking-tight leading-[1.16]">
                    Membaca tumbuh kembang anak dengan presisi klinis.
                </h2>
                <p class="mt-3 text-[15px] text-[#48605a] leading-relaxed max-w-lg">
                    Data penimbangan kader dihitung otomatis ke standar WHO 2006 dan langsung siap diverifikasi tenaga gizi Puskesmas.
                </p>
            </div>

            <!-- Centerpiece Interactive Visual: Custom Growth Curve Canvas -->
            <div class="relative z-10 my-6 bg-white/85 backdrop-blur-sm border border-[#d6e7e1] rounded-2xl p-6 xl:p-7 shadow-[0_24px_54px_-24px_rgba(15,36,30,0.14)] max-w-2xl">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                    <div>
                        <span id="stageMetricLabel" class="text-[11px] font-bold uppercase tracking-wider text-[#526862]">Kurva Panjang / Tinggi Badan (TB/U)</span>
                        <div class="flex items-baseline gap-2.5 mt-1">
                            <span id="stageMetricValue" class="text-2xl font-extrabold text-[#0f241e] tabular-nums">+0.42 SD</span>
                            <span id="stageMetricBadge" class="text-xs font-semibold text-[#059669] bg-emerald-50 border border-emerald-200/70 px-2 py-0.5 rounded-md">Gizi &amp; Tumbuh Normal</span>
                        </div>
                    </div>

                    <!-- Interactive Role Switcher -->
                    <div class="inline-flex items-center gap-1.5 bg-[#f2f7f5] p-1 rounded-xl border border-[#dce8e3]" role="tablist" aria-label="Pratinjau Alur NutriGen">
                        <button type="button" onclick="setStageView('kader')" id="tab-kader" aria-selected="true" class="stage-tab px-3 py-1.5 rounded-lg text-xs font-semibold border border-transparent text-[#526862] hover:text-[#0f241e] transition-all">
                            Kader
                        </button>
                        <button type="button" onclick="setStageView('puskesmas')" id="tab-puskesmas" aria-selected="false" class="stage-tab px-3 py-1.5 rounded-lg text-xs font-semibold border border-transparent text-[#526862] hover:text-[#0f241e] transition-all">
                            Puskesmas
                        </button>
                        <button type="button" onclick="setStageView('ibu')" id="tab-ibu" aria-selected="false" class="stage-tab px-3 py-1.5 rounded-lg text-xs font-semibold border border-transparent text-[#526862] hover:text-[#0f241e] transition-all">
                            Orang Tua
                        </button>
                    </div>
                </div>

                <!-- Custom Botanical-Inspired WHO Percentile Band SVG -->
                <div class="relative">
                    <svg viewBox="0 0 540 185" class="w-full h-44 overflow-visible" fill="none">
                        <defs>
                            <linearGradient id="healthyBand" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#10b981" stop-opacity="0.16"/>
                                <stop offset="100%" stop-color="#0ea5e9" stop-opacity="0.03"/>
                            </linearGradient>
                            <linearGradient id="amberBand" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#f59e0b" stop-opacity="0.10"/>
                                <stop offset="100%" stop-color="#f59e0b" stop-opacity="0.01"/>
                            </linearGradient>
                        </defs>

                        <!-- Grid Reference Lines -->
                        <line x1="36" y1="24" x2="528" y2="24" stroke="#e4eeea" stroke-width="1"/>
                        <line x1="36" y1="68" x2="528" y2="68" stroke="#e4eeea" stroke-width="1"/>
                        <line x1="36" y1="112" x2="528" y2="112" stroke="#e4eeea" stroke-width="1"/>
                        <line x1="36" y1="156" x2="528" y2="156" stroke="#dce7e3" stroke-width="1"/>

                        <!-- Y Axis Labels -->
                        <text x="0" y="28" fill="#6b817a" font-size="10" font-weight="600">+2 SD</text>
                        <text x="4" y="72" fill="#059669" font-size="10" font-weight="700">0 SD</text>
                        <text x="2" y="116" fill="#d97706" font-size="10" font-weight="600">-2 SD</text>
                        <text x="2" y="159" fill="#94a3b8" font-size="10" font-weight="500">-3 SD</text>

                        <!-- Normal Zone Band -->
                        <path d="M 36 128 C 165 112, 315 80, 528 36 L 528 104 C 315 124, 165 142, 36 150 Z" fill="url(#healthyBand)"/>

                        <!-- Warning Zone Band -->
                        <path d="M 36 150 C 165 142, 315 124, 528 104 L 528 156 L 36 156 Z" fill="url(#amberBand)"/>

                        <!-- Reference Median Curve -->
                        <path d="M 36 138 C 165 126, 315 98, 528 62" stroke="#94c5b5" stroke-width="1.5" stroke-dasharray="4 4"/>

                        <!-- Active Child Measurement Trajectory -->
                        <path id="activeCurvePath" class="curve-line" d="M 36 136 C 160 120, 310 86, 520 50" stroke="#059669" stroke-width="3.2" stroke-linecap="round"/>

                        <!-- Data Milestone Nodes -->
                        <g id="nodeGroup">
                            <circle id="node1" class="curve-node" cx="36" cy="136" r="4.5" fill="#ffffff" stroke="#059669" stroke-width="2.5"/>
                            <circle id="node2" class="curve-node" cx="200" cy="108" r="4.5" fill="#ffffff" stroke="#059669" stroke-width="2.5"/>
                            <circle id="node3" class="curve-node" cx="365" cy="74" r="4.5" fill="#ffffff" stroke="#059669" stroke-width="2.5"/>
                            <circle id="node4Glow" class="curve-node" cx="520" cy="50" r="10" fill="#059669" fill-opacity="0.16"/>
                            <circle id="node4" class="curve-node" cx="520" cy="50" r="5.5" fill="#059669" stroke="#ffffff" stroke-width="2.5"/>
                        </g>

                        <!-- X Axis Age Milestones -->
                        <text x="36" y="176" fill="#6b817a" font-size="10" font-weight="600" text-anchor="middle">0 bln</text>
                        <text x="200" y="176" fill="#6b817a" font-size="10" font-weight="600" text-anchor="middle">6 bln</text>
                        <text x="365" y="176" fill="#6b817a" font-size="10" font-weight="600" text-anchor="middle">12 bln</text>
                        <text x="518" y="176" fill="#0f241e" font-size="10" font-weight="700" text-anchor="middle">24 bln</text>
                    </svg>
                </div>

                <!-- Dynamic Role Insight Footer Inside Stage -->
                <div class="mt-4 pt-4 border-t border-[#e5efeb] flex items-center justify-between gap-4">
                    <p id="stageDescription" class="text-xs text-[#48605a] leading-relaxed">
                        <strong class="text-[#0f241e]">Alur Kader:</strong> Input tinggi &amp; berat balita saat Posyandu, Z-Score dihitung instan tanpa rumus manual.
                    </p>
                    <span id="stageActionTag" class="shrink-0 text-[11px] font-bold text-[#0284c7] bg-sky-50 border border-sky-200/70 px-2.5 py-1 rounded-md">
                        LMS WHO 2006
                    </span>
                </div>
            </div>

            <!-- Bottom Balanced Highlights -->
            <div class="relative z-10 grid grid-cols-3 gap-6 max-w-2xl pt-2">
                <div>
                    <div class="text-sm font-bold text-[#0f241e]">Otomatisasi Z-Score</div>
                    <p class="text-xs text-[#526862] mt-0.5">BB/U, TB/U, dan BB/TB akurat.</p>
                </div>
                <div>
                    <div class="text-sm font-bold text-[#0f241e]">Validasi Berjenjang</div>
                    <p class="text-xs text-[#526862] mt-0.5">Verifikasi cepat oleh ahli gizi.</p>
                </div>
                <div>
                    <div class="text-sm font-bold text-[#0f241e]">Buku KIA Digital</div>
                    <p class="text-xs text-[#526862] mt-0.5">Tautan aman langsung ke orang tua.</p>
                </div>
            </div>
        </div>

    </div>

    <script>
        const stageViews = {
            kader: {
                label: 'Kurva Panjang / Tinggi Badan (TB/U)',
                value: '+0.42 SD',
                badge: 'Gizi & Tumbuh Normal',
                badgeClass: 'text-xs font-semibold text-[#059669] bg-emerald-50 border border-emerald-200/70 px-2 py-0.5 rounded-md',
                path: 'M 36 136 C 160 120, 310 86, 520 50',
                stroke: '#059669',
                nodes: [[36, 136], [200, 108], [365, 74], [520, 50]],
                desc: '<strong class="text-[#0f241e]">Alur Kader:</strong> Input tinggi &amp; berat balita saat Posyandu, Z-Score dihitung instan tanpa rumus manual.',
                tag: 'LMS WHO 2006',
                tagClass: 'shrink-0 text-[11px] font-bold text-[#0284c7] bg-sky-50 border border-sky-200/70 px-2.5 py-1 rounded-md'
            },
            puskesmas: {
                label: 'Deteksi Risiko & Intervensi Klinis',
                value: '-2.18 SD',
                badge: 'Perlu Rujukan PMT',
                badgeClass: 'text-xs font-semibold text-amber-700 bg-amber-50 border border-amber-200/80 px-2 py-0.5 rounded-md',
                path: 'M 36 134 C 155 130, 315 128, 520 112',
                stroke: '#d97706',
                nodes: [[36, 134], [200, 130], [365, 124], [520, 112]],
                desc: '<strong class="text-[#0f241e]">Alur Puskesmas:</strong> Ahli gizi meninjau flag risiko stunting, memvalidasi sesi, dan menyusun tindak lanjut.',
                tag: 'Validasi Klinis',
                tagClass: 'shrink-0 text-[11px] font-bold text-amber-700 bg-amber-50 border border-amber-200/80 px-2.5 py-1 rounded-md'
            },
            ibu: {
                label: 'Ringkasan Buku KIA Digital Orang Tua',
                value: '10.8 kg',
                badge: 'Grafik Naik Ideal',
                badgeClass: 'text-xs font-semibold text-sky-700 bg-sky-50 border border-sky-200/80 px-2 py-0.5 rounded-md',
                path: 'M 36 140 C 165 122, 320 92, 520 58',
                stroke: '#0284c7',
                nodes: [[36, 140], [200, 114], [365, 82], [520, 58]],
                desc: '<strong class="text-[#0f241e]">Akses Orang Tua:</strong> Pantau status gizi anak serta saran menu harian lewat tautan WhatsApp pribadi.',
                tag: 'Signed URL',
                tagClass: 'shrink-0 text-[11px] font-bold text-[#059669] bg-emerald-50 border border-emerald-200/70 px-2.5 py-1 rounded-md'
            }
        };

        function setStageView(key) {
            const view = stageViews[key];
            if (!view) return;

            ['kader', 'puskesmas', 'ibu'].forEach((k) => {
                const btn = document.getElementById('tab-' + k);
                if (btn) btn.setAttribute('aria-selected', k === key ? 'true' : 'false');
            });

            document.getElementById('stageMetricLabel').textContent = view.label;
            document.getElementById('stageMetricValue').textContent = view.value;

            const badgeEl = document.getElementById('stageMetricBadge');
            badgeEl.textContent = view.badge;
            badgeEl.className = view.badgeClass;

            const pathEl = document.getElementById('activeCurvePath');
            pathEl.setAttribute('d', view.path);
            pathEl.setAttribute('stroke', view.stroke);

            const nIds = ['node1', 'node2', 'node3', 'node4'];
            view.nodes.forEach((pt, idx) => {
                const el = document.getElementById(nIds[idx]);
                if (!el) return;
                el.setAttribute('cx', pt[0]);
                el.setAttribute('cy', pt[1]);
                if (idx < 3) {
                    el.setAttribute('stroke', view.stroke);
                } else {
                    el.setAttribute('fill', view.stroke);
                    const glow = document.getElementById('node4Glow');
                    if (glow) {
                        glow.setAttribute('cx', pt[0]);
                        glow.setAttribute('cy', pt[1]);
                        glow.setAttribute('fill', view.stroke);
                    }
                }
            });

            document.getElementById('stageDescription').innerHTML = view.desc;
            const tagEl = document.getElementById('stageActionTag');
            tagEl.textContent = view.tag;
            tagEl.className = view.tagClass;
        }
    </script>
</body>
</html>
