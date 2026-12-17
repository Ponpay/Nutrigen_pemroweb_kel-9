@extends('layouts.app')
@section('page-title', 'Dashboard Kader')
@section('content')

@php
    $total = (int) ($statTotal ?? 0);
    $sudah = (int) ($statSudah ?? 0);
    $belum = (int) ($statBelum ?? max(0, $total - $sudah));
    $percent = $total > 0 ? min(100, round(($sudah / $total) * 100)) : 0;
    $todayFormatted = \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y');
    $cleanName = preg_replace('/\s*\(.*?\)/', '', $kaderName ?? 'Kader');
    $posyanduName = Auth::user()->kader?->posyandu?->nama ?? 'Posyandu';
    $sesiAktif = \App\Models\SesiPosyandu::where('posyandu_id', Auth::user()->kader?->posyandu_id)
        ->where('bulan', \Carbon\Carbon::now()->month)
        ->where('tahun', \Carbon\Carbon::now()->year)
        ->first();
    $ringCircumference = 289.03; // 2 * pi * 46
    $ringOffset = round($ringCircumference * (1 - ($percent / 100)), 2);
@endphp

<div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 sm:pt-8 pb-12 flex flex-col gap-6">

    {{-- ============================================================
         HERO BANNER — Luminous Botanical Jade + Live Progress Ring
        ============================================================ --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#0d9488] via-[#059669] to-[#047857] text-white shadow-[0_24px_54px_-20px_rgba(4,120,87,0.45)]">
        <!-- Subtle Architectural Contour SVG -->
        <svg class="absolute inset-0 w-full h-full pointer-events-none opacity-20" viewBox="0 0 1100 320" preserveAspectRatio="xMidYMid slice" fill="none" aria-hidden="true">
            <circle cx="960" cy="40" r="210" stroke="#ffffff" stroke-width="1.2"/>
            <circle cx="960" cy="40" r="290" stroke="#ffffff" stroke-width="1" stroke-dasharray="6 8"/>
            <circle cx="90" cy="310" r="190" stroke="#ffffff" stroke-width="1"/>
            <path d="M-40 260 C 260 190, 560 300, 1140 160" stroke="#ffffff" stroke-opacity="0.55" stroke-width="1.4"/>
        </svg>

        <div class="relative z-10 p-6 sm:p-8 lg:p-9 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
            {{-- Kiri: Sapaan & Aksi Utama --}}
            <div class="lg:col-span-7 flex flex-col">
                <div class="flex flex-wrap items-center gap-2 text-xs font-semibold text-emerald-50/90 mb-3">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 border border-white/20 backdrop-blur-sm">
                        <x-icon name="map-pin" weight="fill" class="text-xs text-emerald-200" />
                        {{ $posyanduName }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-white/15">
                        <x-icon name="calendar-blank" weight="bold" class="text-xs text-emerald-100" />
                        {{ $todayFormatted }}
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white leading-tight">
                    Halo, {{ $cleanName }}
                </h1>
                <p class="text-sm sm:text-[15px] text-emerald-50/90 mt-1.5 max-w-xl leading-relaxed">
                    Kelola penimbangan balita, pantau kurva pertumbuhan Z-Score WHO, dan kirim laporan sesi bulan ini ke Puskesmas.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <a href="{{ route('balita.index') }}"
                       class="inline-flex items-center justify-center gap-2 px-5 h-11 rounded-xl bg-white text-[#047857] hover:bg-emerald-50 text-sm font-bold shadow-lg shadow-emerald-950/15 transition-all active:scale-[0.98]">
                        <x-icon name="scales" weight="bold" class="text-base" />
                        Mulai Timbang
                    </a>
                    <a href="{{ route('balita.create') }}"
                       class="inline-flex items-center justify-center gap-2 px-4 h-11 rounded-xl bg-white/15 hover:bg-white/25 text-white border border-white/25 backdrop-blur-sm text-sm font-semibold transition-all active:scale-[0.98]">
                        <x-icon name="user-plus" weight="bold" class="text-base" />
                        Balita Baru
                    </a>

                    @if($sesiAktif && $sesiAktif->status === 'dikirim')
                        <span class="inline-flex items-center gap-1.5 px-3.5 h-11 rounded-xl bg-emerald-950/25 border border-white/20 text-xs sm:text-sm font-semibold text-emerald-50">
                            <x-icon name="check-circle" weight="fill" class="text-emerald-200 text-base" />
                            Sesi Terkirim
                        </span>
                        <form action="{{ route('sesi.tarik-kembali') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menarik kembali data ini untuk diperbaiki?');">
                            @csrf
                            <button type="submit" class="inline-flex items-center justify-center px-3.5 h-11 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs sm:text-sm font-semibold border border-white/20 transition-colors">
                                Tarik Kembali Sesi
                            </button>
                        </form>
                    @elseif($sudah > 0)
                        <button type="button" onclick="document.getElementById('modalKirimSesi').classList.remove('hidden')"
                                class="inline-flex items-center justify-center gap-2 px-4 h-11 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 text-sm font-bold shadow-md transition-all active:scale-[0.98]">
                            Kirim ke Puskesmas
                            <x-icon name="paper-plane-right" weight="fill" class="text-sm" />
                        </button>
                    @endif
                </div>
            </div>

            {{-- Kanan: Ringkasan Capaian Sesi dengan SVG Progress Ring --}}
            <div class="lg:col-span-5">
                <div class="rounded-2xl bg-white/15 backdrop-blur-md border border-white/25 p-5 sm:p-6 flex items-center gap-5">
                    <div class="relative w-24 h-24 sm:w-28 sm:h-28 shrink-0 flex items-center justify-center">
                        <svg class="w-full h-full -rotate-90" viewBox="0 0 108 108" fill="none">
                            <circle cx="54" cy="54" r="46" stroke="rgba(255,255,255,0.22)" stroke-width="8"/>
                            <circle cx="54" cy="54" r="46" stroke="#ffffff" stroke-width="8" stroke-linecap="round"
                                    stroke-dasharray="{{ $ringCircumference }}" stroke-dashoffset="{{ $ringOffset }}"
                                    class="transition-all duration-700"/>
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                            <span class="text-2xl sm:text-[26px] font-extrabold tabular-nums leading-none text-white">{{ $percent }}%</span>
                            <span class="text-[10px] font-semibold uppercase tracking-wider text-emerald-100 mt-1">Tercapai</span>
                        </div>
                    </div>

                    <div class="flex-1 min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-widest text-emerald-100/90">Capaian Sesi Bulan Ini</p>
                        <div class="flex items-baseline gap-1.5 mt-1">
                            <span class="text-3xl font-extrabold tabular-nums text-white">{{ $sudah }}</span>
                            <span class="text-sm font-medium text-emerald-100">dari {{ $total }} balita</span>
                        </div>

                        <div class="mt-3.5 pt-3 border-t border-white/20 flex items-center justify-between gap-2 text-xs font-semibold">
                            <span class="inline-flex items-center gap-1.5 text-white">
                                <span class="w-2 h-2 rounded-full bg-emerald-200"></span>
                                Selesai {{ $sudah }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 text-emerald-100/90">
                                <span class="w-2 h-2 rounded-full bg-amber-300"></span>
                                Sisa {{ $belum }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal Kirim Sesi -->
    <div id="modalKirimSesi" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="document.getElementById('modalKirimSesi').classList.add('hidden')"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl border border-slate-100 w-full max-w-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-slate-900">Konfirmasi Kirim Sesi</h3>
                <button type="button" onclick="document.getElementById('modalKirimSesi').classList.add('hidden')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
                    <x-icon name="x" weight="bold" class="text-lg" />
                </button>
            </div>

            @if($belum > 0)
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-5">
                <div class="flex gap-3">
                    <div class="text-amber-500 mt-0.5"><x-icon name="warning-circle" weight="fill" class="text-xl" /></div>
                    <div>
                        <p class="text-sm font-bold text-amber-900">Perhatian: Target belum 100%</p>
                        <p class="text-xs text-amber-700 mt-1">Masih ada <span class="font-bold">{{ $belum }} balita</span> yang belum ditimbang pada sesi ini. Data ini akan dilaporkan sebagai balita yang mangkir.</p>
                    </div>
                </div>
            </div>
            @endif

            <form action="{{ route('sesi.kirim') }}" method="POST">
                @csrf
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Catatan / Kendala Lapangan (Opsional)</label>
                    <textarea name="catatan_kader" rows="3" placeholder="Contoh: {{ $belum > 0 ? $belum . ' balita tidak hadir karena di luar kota / sedang sakit' : 'Sesi berjalan lancar' }}" class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 text-sm p-3"></textarea>
                    <p class="text-xs text-slate-500 mt-1">Catatan ini akan diteruskan ke petugas gizi Puskesmas.</p>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('modalKirimSesi').classList.add('hidden')" class="px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl transition-all active:scale-95">Tetap Kirim ke Puskesmas</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ============================================================
         ALERT VALIDASI ULANG
        ============================================================ --}}
    @if(($statRevisi ?? 0) > 0)
    <div class="rounded-2xl bg-gradient-to-r from-amber-50 to-orange-50/70 border border-amber-200/90 p-4 sm:p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-sm">
        <div class="flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                <x-icon name="arrows-counter-clockwise" weight="bold" class="text-xl" />
            </div>
            <div>
                <h3 class="text-sm font-bold text-amber-950"><span class="tabular-nums">{{ $statRevisi }}</span> Balita Memerlukan Validasi Ulang</h3>
                <p class="text-xs sm:text-sm text-amber-900/80 mt-0.5">Puskesmas mendeteksi anomali data penimbangan dan meminta pengukuran ulang.</p>
            </div>
        </div>
        <a href="{{ route('kader.validasi-ulang') }}" class="inline-flex items-center justify-center gap-1.5 px-4 h-10 bg-amber-500 hover:bg-amber-600 text-white text-sm font-bold rounded-xl shadow-sm transition-all shrink-0 active:scale-[0.98]">
            Validasi Ulang Sekarang <x-icon name="arrow-right" weight="bold" />
        </a>
    </div>
    @endif

    {{-- ============================================================
         4 INTERACTIVE KPI STAT CARDS
        ============================================================ --}}
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
            $kpis = [
                [
                    'label' => 'Total Balita',
                    'value' => $total,
                    'sub' => 'Sasaran aktif posyandu',
                    'icon' => 'users',
                    'iconBg' => 'bg-teal-50 text-teal-600 border-teal-100',
                    'subCls' => 'text-teal-700',
                    'url' => route('balita.index'),
                ],
                [
                    'label' => 'Sudah Diukur',
                    'value' => $sudah,
                    'sub' => $percent . '% target tercapai',
                    'icon' => 'check-circle',
                    'iconBg' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                    'subCls' => 'text-emerald-700',
                    'url' => route('balita.index', ['filter' => 'selesai']),
                ],
                [
                    'label' => 'Belum Diukur',
                    'value' => $belum,
                    'sub' => 'Menunggu penimbangan',
                    'icon' => 'clock',
                    'iconBg' => 'bg-amber-50 text-amber-600 border-amber-100',
                    'subCls' => 'text-amber-700',
                    'url' => route('balita.index', ['filter' => 'belum_diukur']),
                ],
                [
                    'label' => 'Perlu Pantauan',
                    'value' => $statPerlu ?? 0,
                    'sub' => 'Prioritas gizi khusus',
                    'icon' => 'heartbeat',
                    'iconBg' => 'bg-rose-50 text-rose-600 border-rose-100',
                    'subCls' => 'text-rose-700',
                    'url' => route('balita.index'),
                ],
            ];
        @endphp
        @foreach($kpis as $kpi)
        <a href="{{ $kpi['url'] }}"
           class="group rounded-2xl bg-white border border-slate-200/90 hover:border-emerald-300 shadow-sm hover:shadow-md hover:-translate-y-0.5 p-5 flex flex-col justify-between transition-all duration-200">
            <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">{{ $kpi['label'] }}</p>
                <span class="w-9 h-9 rounded-xl border {{ $kpi['iconBg'] }} flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                    <x-icon name="{{ $kpi['icon'] }}" weight="fill" class="text-lg" />
                </span>
            </div>
            <div class="mt-4">
                <p class="text-3xl font-extrabold tabular-nums text-slate-900 leading-none">{{ $kpi['value'] }}</p>
                <p class="mt-2 text-xs font-semibold {{ $kpi['subCls'] }} flex items-center justify-between">
                    <span class="truncate">{{ $kpi['sub'] }}</span>
                    <x-icon name="arrow-right" weight="bold" class="text-xs opacity-0 -translate-x-1 group-hover:opacity-100 group-hover:translate-x-0 transition-all shrink-0" />
                </p>
            </div>
        </a>
        @endforeach
    </section>

    {{-- ============================================================
         WORKSPACE: PRIORITAS GIZI + AGENDA & AKSI CEPAT
        ============================================================ --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- PRIORITAS PEMANTAUAN GIZI --}}
        <section class="lg:col-span-7 flex flex-col gap-3.5">
            <div class="flex items-end justify-between gap-3">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900 tracking-tight">Prioritas Pemantauan Gizi</h2>
                    <p class="text-sm text-slate-500 mt-0.5">Balita dengan catatan gizi khusus yang perlu pendampingan rutin</p>
                </div>
                <a href="{{ route('balita.index') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 transition-colors shrink-0">
                    Semua Balita <x-icon name="arrow-right" weight="bold" />
                </a>
            </div>

            <div class="bg-white border border-slate-200/90 rounded-2xl shadow-sm overflow-hidden">
                <ul class="divide-y divide-slate-100">
                    @forelse($priorityChildren ?? [] as $child)
                        @php
                            $isDanger = ($child->statusType ?? 'warning') === 'danger';
                            $isBoy = ($child->gender ?? 'L') === 'L';
                            $initials = strtoupper(substr($child->name ?? 'AN', 0, 2));
                        @endphp
                        <li>
                            <a href="{{ route('balita.show', $child->id) }}" class="group flex items-center gap-4 p-4 sm:px-5 sm:py-4 hover:bg-emerald-50/40 transition-colors">
                                <div class="shrink-0 w-11 h-11 rounded-2xl text-sm font-extrabold flex items-center justify-center border {{ $isDanger ? 'bg-rose-50 text-rose-600 border-rose-200/80' : 'bg-amber-50 text-amber-700 border-amber-200/80' }}">
                                    {{ $initials }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-sm font-bold text-slate-900 group-hover:text-emerald-800 truncate transition-colors">{{ Str::title($child->name) }}</h3>
                                        <span class="shrink-0 inline-flex items-center justify-center w-5 h-5 rounded-md {{ $isBoy ? 'bg-sky-50 text-sky-600' : 'bg-pink-50 text-pink-600' }} text-[11px] font-bold">
                                            <x-icon name="{{ $isBoy ? 'gender-male' : 'gender-female' }}" weight="fill" class="text-[12px]" />
                                        </span>
                                    </div>
                                    <div class="mt-0.5 text-xs text-slate-500 flex items-center gap-1.5 leading-snug">
                                        <span class="truncate">Ibu {{ $child->mother ?? '-' }}</span>
                                        <span class="text-slate-300">•</span>
                                        <span class="shrink-0 font-medium text-slate-600 tabular-nums">{{ $child->age }}</span>
                                    </div>
                                </div>
                                <div class="shrink-0 flex items-center gap-2.5">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full {{ $isDanger ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }} text-[11px] font-bold">
                                        <x-icon name="{{ $isDanger ? 'warning' : 'activity' }}" weight="fill" class="text-xs" />
                                        {{ $child->shortStatus ?? 'Gizi' }}
                                    </span>
                                    <x-icon name="caret-right" weight="bold" class="text-slate-300 group-hover:text-emerald-600 group-hover:translate-x-0.5 transition-all" />
                                </div>
                            </a>
                        </li>
                    @empty
                        <li class="p-10 text-center">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-3 text-2xl">
                                <x-icon name="check-circle" weight="fill" />
                            </div>
                            <p class="text-sm font-bold text-slate-900">Seluruh balita terpantau baik</p>
                            <p class="text-xs sm:text-sm text-slate-500 mt-1">Tidak ada balita yang memerlukan tindakan gizi khusus saat ini.</p>
                        </li>
                    @endforelse
                </ul>
                <div class="border-t border-slate-100 bg-slate-50/70 sm:hidden">
                    <a href="{{ route('balita.index') }}" class="flex items-center justify-center gap-1.5 w-full h-11 text-sm font-bold text-emerald-700">
                        Lihat Semua Balita <x-icon name="arrow-right" weight="bold" />
                    </a>
                </div>
            </div>
        </section>

        {{-- AGENDA + REKAP LAPORAN + PINTASAN KADER --}}
        <section class="lg:col-span-5 flex flex-col gap-5">
            <div class="flex flex-col gap-3.5">
                <div class="flex items-end justify-between">
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900 tracking-tight">Agenda Posyandu</h2>
                        <p class="text-sm text-slate-500 mt-0.5">Jadwal sesi penimbangan terdekat</p>
                    </div>
                    <a href="{{ route('jadwal.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-emerald-700 hover:text-emerald-800">
                        Kelola <x-icon name="arrow-right" weight="bold" />
                    </a>
                </div>

                @if(isset($jadwalTerdekat) && $jadwalTerdekat)
                    <a href="{{ route('jadwal.index') }}" class="group bg-white border border-slate-200/90 rounded-2xl p-5 shadow-sm flex items-start gap-4 hover:border-emerald-300 hover:shadow-md transition-all">
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-50 text-emerald-800 flex flex-col items-center justify-center shrink-0 border border-emerald-200/70">
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-600">{{ $jadwalTerdekat['tgl_bulan'] ?? 'DES' }}</span>
                            <span class="text-2xl font-extrabold leading-none tabular-nums mt-0.5">{{ $jadwalTerdekat['tgl_nomor'] ?? '20' }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-emerald-800 leading-snug mb-2 transition-colors">{{ $jadwalTerdekat['judul'] }}</h3>
                            <div class="text-xs text-slate-500 flex flex-col gap-1.5 mb-3">
                                <div class="flex items-center gap-1.5"><x-icon name="clock" class="text-emerald-600 shrink-0" /> <span class="truncate">{{ $jadwalTerdekat['waktu'] }}</span></div>
                                <div class="flex items-center gap-1.5"><x-icon name="map-pin" class="text-emerald-600 shrink-0" /> <span class="truncate">{{ $jadwalTerdekat['lokasi'] }}</span></div>
                            </div>
                            @php
                                $st = $jadwalTerdekat['status_type'] ?? 'upcoming';
                                $chipCls = $st === 'today' ? 'bg-amber-100 text-amber-800 border border-amber-200' : ($st === 'past' ? 'bg-slate-100 text-slate-500' : 'bg-emerald-600 text-white');
                                $chipIcon = $st === 'today' ? 'warning' : 'hourglass';
                            @endphp
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full {{ $chipCls }} text-[11px] font-bold">
                                <x-icon name="{{ $chipIcon }}" weight="fill" /> {{ $jadwalTerdekat['countdown'] }}
                            </span>
                        </div>
                    </a>
                @else
                    <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-6 text-center text-slate-500">
                        <div class="w-11 h-11 rounded-2xl bg-slate-50 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                            <x-icon name="calendar-plus" weight="bold" class="text-xl" />
                        </div>
                        <p class="text-sm font-bold text-slate-800">Belum ada agenda jadwal</p>
                        <a href="{{ route('jadwal.index') }}" class="text-xs font-bold text-emerald-700 hover:underline mt-1.5 inline-block">+ Buat jadwal posyandu</a>
                    </div>
                @endif
            </div>

            {{-- Rekap Laporan Bulanan Card --}}
            <div class="bg-gradient-to-br from-emerald-50/90 via-white to-teal-50/70 border border-emerald-200/80 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-emerald-600 text-white shadow-sm shadow-emerald-600/25 flex items-center justify-center shrink-0">
                        <x-icon name="file-pdf" weight="bold" class="text-xl" />
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 mb-0.5">Rekap Laporan Bulanan</h3>
                        <p class="text-xs text-slate-600">Unduh laporan PDF/Excel untuk Puskesmas.</p>
                    </div>
                </div>
                <a href="{{ route('laporan.index') }}" class="w-full sm:w-auto px-4 h-10 bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold rounded-xl shadow-sm flex items-center justify-center gap-1.5 shrink-0 transition-all active:scale-[0.98]">
                    Buka <x-icon name="arrow-right" weight="bold" />
                </a>
            </div>
        </section>
    </div>
</div>
@endsection
