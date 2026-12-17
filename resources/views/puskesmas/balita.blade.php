@extends('layouts.puskesmas')
@section('page-title', 'Data Balita')
@section('content')

@php
    $q           = $filters['q'] ?? '';
    $posyanduId  = $filters['posyandu_id'] ?? '';
    $statusGizi  = $filters['status_gizi'] ?? '';

    $totalBalita   = (int) ($kpis['total'] ?? 0);
    $totalStunting = (int) ($kpis['stunting'] ?? 0);
    $totalRisiko   = (int) ($kpis['risiko'] ?? 0);
    $totalNormal   = max(0, $totalBalita - $totalStunting - $totalRisiko);
@endphp

<div class="space-y-6 flex flex-col pb-8">

    {{-- ============================================================
         HERO BANNER — Direktori Balita Puskesmas
        ============================================================ --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#0d9488] via-[#059669] to-[#047857] text-white shadow-[0_22px_50px_-18px_rgba(4,120,87,0.42)]">
        <svg class="absolute inset-0 w-full h-full pointer-events-none opacity-20" viewBox="0 0 1100 280" preserveAspectRatio="xMidYMid slice" fill="none" aria-hidden="true">
            <circle cx="980" cy="30" r="200" stroke="#ffffff" stroke-width="1.2"/>
            <circle cx="980" cy="30" r="280" stroke="#ffffff" stroke-width="1" stroke-dasharray="6 8"/>
            <path d="M-40 230 C 260 165, 580 265, 1140 135" stroke="#ffffff" stroke-opacity="0.5" stroke-width="1.3"/>
        </svg>

        <div class="relative z-10 p-6 sm:p-8 flex flex-col xl:flex-row xl:items-center justify-between gap-6">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 border border-white/20 text-xs font-semibold text-emerald-50 mb-3">
                    <i class="ph-fill ph-baby text-emerald-200"></i>
                    <span>Rekam Antropometri Wilayah</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white leading-tight">
                    Direktori Balita
                </h1>
                <p class="text-sm text-emerald-50/90 mt-1.5 leading-relaxed">
                    Pantau rekam medis, riwayat penimbangan, dan klasifikasi status gizi WHO 2006 dari seluruh Posyandu binaan Puskesmas.
                </p>
            </div>

            {{-- 4 Compact Interactive KPI Tiles --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 shrink-0">
                <button type="button" onclick="document.getElementById('hiddenStatusGizi').value = ''; document.getElementById('filterForm').submit();"
                        class="text-left rounded-2xl bg-white/15 hover:bg-white/25 backdrop-blur-md border border-white/25 px-4 py-3.5 min-w-[125px] transition-all">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-emerald-100">Total Balita</span>
                    <span class="block text-2xl font-extrabold tabular-nums text-white mt-1 leading-none">{{ number_format($totalBalita) }}</span>
                </button>

                <button type="button" onclick="document.getElementById('hiddenStatusGizi').value = 'normal'; document.getElementById('filterForm').submit();"
                        class="text-left rounded-2xl bg-white/15 hover:bg-white/25 backdrop-blur-md border border-white/25 px-4 py-3.5 min-w-[125px] transition-all">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-emerald-100">Gizi Normal</span>
                    <span class="block text-2xl font-extrabold tabular-nums text-emerald-100 mt-1 leading-none">{{ number_format($totalNormal) }}</span>
                </button>

                <button type="button" onclick="document.getElementById('hiddenStatusGizi').value = 'risiko'; document.getElementById('filterForm').submit();"
                        class="text-left rounded-2xl bg-amber-400/20 hover:bg-amber-400/30 backdrop-blur-md border border-amber-200/35 px-4 py-3.5 min-w-[125px] transition-all">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-amber-100">Risiko Gizi</span>
                    <span class="block text-2xl font-extrabold tabular-nums text-amber-200 mt-1 leading-none">{{ number_format($totalRisiko) }}</span>
                </button>

                <button type="button" onclick="document.getElementById('hiddenStatusGizi').value = 'stunting'; document.getElementById('filterForm').submit();"
                        class="text-left rounded-2xl bg-rose-500/25 hover:bg-rose-500/35 backdrop-blur-md border border-rose-200/35 px-4 py-3.5 min-w-[125px] transition-all">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-rose-100">Stunting</span>
                    <span class="block text-2xl font-extrabold tabular-nums text-white mt-1 leading-none">{{ number_format($totalStunting) }}</span>
                </button>
            </div>
        </div>
    </section>

    {{-- ============================================================
         MAIN TABLE WORKSPACE CARD
        ============================================================ --}}
    <div class="bg-white border border-slate-200/90 rounded-2xl shadow-sm flex flex-col flex-1 overflow-hidden">

        {{-- Search & Filter Toolbar --}}
        <div class="p-5 sm:p-6 border-b border-slate-100 relative z-20 bg-slate-50/50">
            <form action="{{ route('puskesmas.balita') }}" method="GET" id="filterForm" class="flex flex-col gap-4">

                <div class="flex flex-col lg:flex-row gap-3 items-stretch lg:items-center">
                    {{-- Search Bar --}}
                    <div class="relative flex-1">
                        <i class="ph-bold ph-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg pointer-events-none"></i>
                        <input type="text" name="q" value="{{ $q }}" id="searchInput"
                            placeholder="Cari nama balita atau NIK untuk melihat rekam medis..."
                            class="w-full h-11 pl-11 pr-24 rounded-xl bg-white border border-slate-200 hover:border-slate-300 text-slate-800 text-sm font-medium placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/12 shadow-sm transition-all">
                        <div class="absolute right-1.5 top-1/2 -translate-y-1/2 flex items-center gap-1">
                            @if($q || $posyanduId || $statusGizi)
                                <a href="{{ route('puskesmas.balita') }}" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition-colors">
                                    Reset
                                </a>
                            @endif
                            <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-colors">
                                Cari
                            </button>
                        </div>
                    </div>

                    {{-- Alpine Dropdown for Posyandu --}}
                    <div x-data="{
                            open: false,
                            selectPosyandu(id) {
                                document.getElementById('hiddenPosyanduId').value = id;
                                document.getElementById('filterForm').submit();
                            }
                        }"
                        class="relative w-full lg:w-72 shrink-0"
                        @click.outside="open = false">

                        <input type="hidden" name="posyandu_id" id="hiddenPosyanduId" value="{{ $posyanduId }}">

                        <button type="button" @click="open = !open"
                            class="flex items-center justify-between w-full h-11 px-4 bg-white border border-slate-200 hover:border-emerald-300 rounded-xl text-xs font-bold text-slate-700 shadow-sm focus:outline-none focus:ring-4 focus:ring-emerald-500/12 transition-all">
                            <div class="flex items-center gap-2.5 truncate">
                                <i class="ph-fill ph-map-pin text-emerald-600 text-base shrink-0"></i>
                                <span class="truncate">
                                    @if($posyanduId)
                                        {{ collect($posyandus)->firstWhere('id', (int)$posyanduId)['nama'] ?? 'Semua Posyandu' }}
                                    @else
                                        Semua Posyandu
                                    @endif
                                </span>
                            </div>
                            <i class="ph-bold ph-caret-down text-slate-400 text-xs shrink-0"></i>
                        </button>

                        <div x-show="open"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="transform opacity-0 scale-95"
                            x-transition:enter-end="transform opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="transform opacity-100 scale-100"
                            x-transition:leave-end="transform opacity-0 scale-95"
                            style="display: none;"
                            class="absolute right-0 top-full mt-2 w-full bg-white border border-slate-200 rounded-xl shadow-xl overflow-hidden z-50 max-h-[300px] overflow-y-auto">

                            <button type="button" @click="selectPosyandu('')" class="w-full text-left px-4 py-2.5 text-xs hover:bg-emerald-50/60 transition-colors {{ !$posyanduId ? 'font-extrabold text-emerald-700 bg-emerald-50/70' : 'font-semibold text-slate-700' }}">
                                Semua Posyandu
                            </button>

                            @foreach($posyandus as $ps)
                                <button type="button" @click="selectPosyandu('{{ $ps['id'] }}')" class="w-full text-left px-4 py-2.5 text-xs hover:bg-emerald-50/60 transition-colors border-t border-slate-100 {{ (string)$posyanduId === (string)$ps['id'] ? 'font-extrabold text-emerald-700 bg-emerald-50/70' : 'font-semibold text-slate-700' }}">
                                    {{ $ps['nama'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Segmented Status Filter Pills --}}
                <div class="flex items-center gap-2 overflow-x-auto hide-scrollbar">
                    <input type="hidden" name="status_gizi" value="{{ $statusGizi }}" id="hiddenStatusGizi">

                    @php
                        $statuses = [
                            ''         => ['label' => 'Semua Status', 'icon' => 'ph-list-bullets', 'active' => 'bg-emerald-600 text-white border-emerald-600 shadow-sm'],
                            'stunting' => ['label' => 'Stunting',     'icon' => 'ph-warning-circle', 'active' => 'bg-rose-600 text-white border-rose-600 shadow-sm'],
                            'risiko'   => ['label' => 'Risiko Gizi',  'icon' => 'ph-warning', 'active' => 'bg-amber-500 text-white border-amber-500 shadow-sm'],
                            'normal'   => ['label' => 'Normal',       'icon' => 'ph-check-circle', 'active' => 'bg-emerald-600 text-white border-emerald-600 shadow-sm'],
                        ];
                    @endphp

                    @foreach($statuses as $val => $s)
                        @php $isActive = $statusGizi === $val; @endphp
                        <button type="button"
                                onclick="document.getElementById('hiddenStatusGizi').value = '{{ $val }}'; document.getElementById('filterForm').submit();"
                                class="px-4 py-2 rounded-full text-xs font-bold border flex items-center gap-2 whitespace-nowrap transition-all {{ $isActive ? $s['active'] : 'bg-white text-slate-600 border-slate-200 hover:border-emerald-300 hover:text-emerald-700' }}">
                            <i class="ph-bold {{ $s['icon'] }} text-sm"></i>
                            <span>{{ $s['label'] }}</span>
                        </button>
                    @endforeach
                </div>
            </form>
        </div>

        {{-- Data Table Area --}}
        <div class="overflow-x-auto bg-white relative z-0">
            @if($balitas->count() > 0)
                <table class="w-full text-left border-collapse min-w-[920px]">
                    <thead class="bg-slate-50/90 border-b border-slate-200/80">
                        <tr>
                            <th class="px-6 py-3.5 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Anak &amp; Identitas</th>
                            <th class="px-6 py-3.5 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Posyandu</th>
                            <th class="px-6 py-3.5 text-[11px] font-bold text-slate-500 uppercase tracking-wider text-center">Status Gizi (WHO)</th>
                            <th class="px-6 py-3.5 text-[11px] font-bold text-slate-500 uppercase tracking-wider text-center">Pengukuran Terakhir</th>
                            <th class="px-6 py-3.5 text-[11px] font-bold text-slate-500 uppercase tracking-wider text-right">Rekam Medis</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($balitas as $child)
                            @php
                                $statusBg = 'bg-emerald-50';
                                $statusBorder = 'border-emerald-200';
                                $statusText = 'text-emerald-700';
                                $statusDot = 'bg-emerald-500';

                                if (($child['statusType'] ?? '') === 'warning') {
                                    $statusBg = 'bg-amber-50';
                                    $statusBorder = 'border-amber-200';
                                    $statusText = 'text-amber-700';
                                    $statusDot = 'bg-amber-500';
                                }
                                if (($child['statusType'] ?? '') === 'danger') {
                                    $statusBg = 'bg-rose-50';
                                    $statusBorder = 'border-rose-200';
                                    $statusText = 'text-rose-700';
                                    $statusDot = 'bg-rose-500';
                                }

                                $isGirl = in_array(strtolower($child['jenis_kelamin'] ?? ''), ['p', 'perempuan', 'female']);
                                $avatarBg = $isGirl ? 'bg-pink-50 text-pink-600 border-pink-200/80' : 'bg-sky-50 text-sky-600 border-sky-200/80';
                                $genderTextClass = $isGirl ? 'text-pink-600' : 'text-sky-600';

                                $latest = count($child['pengukurans'] ?? []) > 0 ? $child['pengukurans'][0] : null;
                                $latestDate = $latest ? ($latest['tanggal_ukur'] ?? $latest['created_at'] ?? null) : null;
                                $initials = collect(explode(' ', $child['nama']))->map(fn($n) => substr($n, 0, 1))->take(2)->join('');
                            @endphp
                            <tr class="hover:bg-emerald-50/35 transition-colors group cursor-pointer" onclick="window.location='{{ route('puskesmas.balita.show', $child['id']) }}'">

                                {{-- Col 1: Nama --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3.5">
                                        <div class="w-10 h-10 rounded-xl {{ $avatarBg }} flex items-center justify-center font-extrabold text-xs shrink-0 border uppercase">
                                            {{ $initials }}
                                        </div>
                                        <div class="flex flex-col min-w-0">
                                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-emerald-700 transition-colors truncate" title="{{ $child['nama'] }}">
                                                {{ $child['nama'] }}
                                            </h3>
                                            <div class="flex items-center gap-1.5 mt-0.5 text-xs">
                                                <span class="font-semibold {{ $genderTextClass }}">{{ $isGirl ? 'Perempuan' : 'Laki-laki' }}</span>
                                                @if(!empty($child['nik']))
                                                    <span class="text-slate-300">&bull;</span>
                                                    <span class="font-medium text-slate-500 tabular-nums">NIK: {{ mask_sensitive($child['nik'] ?? '') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                {{-- Col 2: Posyandu --}}
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-700">
                                        <i class="ph-fill ph-map-pin text-emerald-500 text-sm shrink-0"></i>
                                        <span class="truncate max-w-[180px]">{{ $child['posyandu']['nama'] ?? '-' }}</span>
                                    </span>
                                </td>

                                {{-- Col 3: Status Gizi Pill --}}
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border {{ $statusBg }} {{ $statusBorder }} {{ $statusText }} text-[11px] font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $statusDot }}"></span>
                                        {{ $child['statusLabel'] ?? 'Normal' }}
                                    </span>
                                </td>

                                {{-- Col 4: Pengukuran Terakhir --}}
                                <td class="px-6 py-4 text-center">
                                    @if($latest)
                                        <div class="inline-flex flex-col items-center">
                                            <span class="text-xs font-bold text-slate-800 tabular-nums">{{ $latestDate ? date('d M Y', strtotime($latestDate)) : '-' }}</span>
                                            <span class="text-[11px] font-semibold text-slate-500 mt-0.5 tabular-nums">
                                                {{ $latest['berat_badan'] }} kg &middot; {{ $latest['tinggi_badan'] }} cm
                                            </span>
                                        </div>
                                    @else
                                        <span class="text-xs font-medium text-slate-400 italic">Belum ada riwayat</span>
                                    @endif
                                </td>

                                {{-- Col 5: Aksi --}}
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('puskesmas.balita.show', $child['id']) }}" onclick="event.stopPropagation()"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 group-hover:bg-emerald-600 group-hover:border-emerald-600 group-hover:text-white transition-all">
                                        <span>Detail</span>
                                        <i class="ph-bold ph-arrow-right text-xs"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Pagination Area --}}
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/60">
                    {{ $balitas->links() }}
                </div>
            @else
                {{-- Empty State --}}
                <div class="flex flex-col items-center justify-center min-h-[420px] text-center p-8 bg-slate-50/30">
                    <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center mb-4">
                        <i class="ph-bold ph-magnifying-glass text-3xl"></i>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-800 mb-1">Data Balita Tidak Ditemukan</h3>
                    <p class="text-sm text-slate-500 max-w-sm mb-6 leading-relaxed">
                        Tidak ada balita yang cocok dengan filter atau kata kunci pencarian Anda.
                    </p>
                    <a href="{{ route('puskesmas.balita') }}" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-all shadow-sm inline-flex items-center gap-2">
                        <i class="ph-bold ph-arrow-counter-clockwise text-sm"></i>
                        Atur Ulang Pencarian
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
