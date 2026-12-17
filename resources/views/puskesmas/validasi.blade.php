@extends('layouts.puskesmas')
@section('page-title', 'Antrean Validasi Data')
@section('content')

@php
    $filters = [
        'tab'         => request('tab', 'pending'),
        'posyandu_id' => request('posyandu_id', ''),
    ];

    $c_pending  = (int) ($stats['pending']  ?? 0);
    $c_normal   = (int) ($stats['normal']   ?? 0);
    $c_anomali  = (int) ($stats['anomali']  ?? 0);
    $c_berisiko = (int) ($stats['berisiko'] ?? 0);
    $urgentCount = $c_berisiko + $c_anomali;

    $searchableItems = array_map(function($c) {
        return [
            'id' => $c['id'],
            'searchStr' => strtolower(($c['name'] ?? '') . ' ' . ($c['nik'] ?? '') . ' ' . ($c['kader'] ?? '') . ' ' . ($c['posyandu'] ?? ''))
        ];
    }, $children);

    $tabs = [
        'pending'  => ['label' => 'Semua Antrean',     'count' => $c_pending,  'icon' => 'ph-list-bullets',   'pillActive' => 'bg-emerald-600 text-white border-emerald-600 shadow-sm', 'badgeActive' => 'bg-white/25 text-white', 'badgeIdle' => 'bg-slate-100 text-slate-600'],
        'berisiko' => ['label' => 'Indikasi Stunting', 'count' => $c_berisiko, 'icon' => 'ph-warning',        'pillActive' => 'bg-rose-600 text-white border-rose-600 shadow-sm',       'badgeActive' => 'bg-white/25 text-white', 'badgeIdle' => 'bg-rose-50 text-rose-700'],
        'anomali'  => ['label' => 'Risiko Gizi',       'count' => $c_anomali,  'icon' => 'ph-warning-circle', 'pillActive' => 'bg-amber-500 text-white border-amber-500 shadow-sm',     'badgeActive' => 'bg-white/25 text-white', 'badgeIdle' => 'bg-amber-50 text-amber-700'],
        'normal'   => ['label' => 'Normal',            'count' => $c_normal,   'icon' => 'ph-check-circle',   'pillActive' => 'bg-emerald-600 text-white border-emerald-600 shadow-sm', 'badgeActive' => 'bg-white/25 text-white', 'badgeIdle' => 'bg-emerald-50 text-emerald-700'],
    ];
    $activeTabId = array_key_exists($filters['tab'], $tabs) ? $filters['tab'] : 'pending';
@endphp

<div x-data="validationQueue" class="space-y-6 pb-12">

    {{-- ============================================================
         HERO BANNER — Antrean Validasi Klinis
        ============================================================ --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#0d9488] via-[#059669] to-[#047857] text-white shadow-[0_22px_50px_-18px_rgba(4,120,87,0.42)]">
        <svg class="absolute inset-0 w-full h-full pointer-events-none opacity-20" viewBox="0 0 1100 260" preserveAspectRatio="xMidYMid slice" fill="none" aria-hidden="true">
            <circle cx="970" cy="40" r="190" stroke="#ffffff" stroke-width="1.2"/>
            <circle cx="970" cy="40" r="270" stroke="#ffffff" stroke-width="1" stroke-dasharray="6 8"/>
            <path d="M-40 220 C 280 155, 620 250, 1140 120" stroke="#ffffff" stroke-opacity="0.5" stroke-width="1.3"/>
        </svg>

        <div class="relative z-10 p-6 sm:p-8 flex flex-col xl:flex-row xl:items-center justify-between gap-6">
            <div class="max-w-2xl">
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 border border-white/20 text-xs font-semibold text-emerald-50">
                        <i class="ph-fill ph-shield-check text-emerald-200"></i>
                        Validasi Ahli Gizi
                    </span>
                    @if($urgentCount > 0)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-500/30 border border-rose-200/40 text-xs font-bold text-white">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-200 animate-pulse"></span>
                            {{ $urgentCount }} Kasus Prioritas
                        </span>
                    @endif
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white leading-tight">
                    Antrean Validasi Data
                </h1>
                <p class="text-sm text-emerald-50/90 mt-1.5 leading-relaxed">
                    Tinjau hasil pengukuran antropometri dari kader Posyandu, setujui untuk menerbitkan Buku KIA Digital, atau minta pengukuran ulang.
                </p>
            </div>

            {{-- Compact Metric Summary --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 shrink-0">
                <div class="rounded-2xl bg-white/15 backdrop-blur-md border border-white/25 px-4 py-3.5 min-w-[130px]">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-emerald-100">Antrean Aktif</span>
                    <span class="block text-2xl font-extrabold tabular-nums text-white mt-1 leading-none">{{ number_format($c_pending) }}</span>
                </div>
                <div class="rounded-2xl bg-rose-500/25 backdrop-blur-md border border-rose-200/35 px-4 py-3.5 min-w-[130px]">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-rose-100">Butuh Tindakan</span>
                    <span class="block text-2xl font-extrabold tabular-nums text-white mt-1 leading-none">{{ number_format($urgentCount) }}</span>
                </div>
                <div class="col-span-2 sm:col-span-1 rounded-2xl bg-white/15 backdrop-blur-md border border-white/25 px-4 py-3.5 min-w-[130px]">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-emerald-100">Tervalidasi Bln Ini</span>
                    <span class="block text-2xl font-extrabold tabular-nums text-emerald-100 mt-1 leading-none">{{ number_format($stats['valid'] ?? 0, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Banner Link Portal Sukses --}}
    @if(session('portal_link'))
        @php
            $portalLink = session('portal_link');
            $waSent = session('wa_info') !== null;
            $bannerBg     = $waSent ? 'bg-emerald-50' : 'bg-amber-50';
            $bannerBorder = $waSent ? 'border-emerald-200' : 'border-amber-200';
            $bannerIcon   = $waSent ? 'bg-emerald-600' : 'bg-amber-500';
            $bannerTitle  = $waSent ? 'Validasi Pengukuran Berhasil Disimpan' : 'Validasi Berhasil — WhatsApp Belum Terkirim';
            $bannerSub    = $waSent
                ? "Portal link otomatis terkirim ke WhatsApp Ibunda {$portalLink['child_name']}."
                : (session('wa_warning') ?: "Portal link perlu diteruskan manual ke Ibunda {$portalLink['child_name']}.");
            $titleColor   = $waSent ? 'text-emerald-950' : 'text-amber-950';
            $subColor     = $waSent ? 'text-emerald-800' : 'text-amber-800';
            $inputBorder  = $waSent ? 'border-emerald-300' : 'border-amber-300';
            $btnSecondary = $waSent
                ? 'bg-white border border-emerald-300 text-emerald-800 hover:bg-emerald-100'
                : 'bg-white border border-amber-300 text-amber-800 hover:bg-amber-100';
            $copiedColor  = $waSent ? 'bg-emerald-700 text-white' : 'bg-amber-700 text-white';
            $closeColor   = $waSent ? 'text-emerald-600 hover:text-emerald-800' : 'text-amber-600 hover:text-amber-800';
        @endphp
        <div x-data="{ copied: false, show: true }"
             x-show="show"
             class="p-4 {{ $bannerBg }} border {{ $bannerBorder }} rounded-2xl shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl {{ $bannerIcon }} text-white flex items-center justify-center shrink-0">
                    <i class="ph-bold {{ $waSent ? 'ph-check' : 'ph-warning' }} text-base"></i>
                </div>
                <div>
                    <h3 class="text-xs font-bold {{ $titleColor }}">{{ $bannerTitle }}</h3>
                    <p class="text-xs {{ $subColor }} mt-0.5">{{ $bannerSub }}</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <input type="text" readonly value="{{ $portalLink['url'] }}" x-ref="portalUrl" class="w-56 text-xs bg-white border {{ $inputBorder }} rounded-lg px-2.5 py-1.5 text-slate-700 focus:outline-none font-mono">
                <button @click="navigator.clipboard.writeText($refs.portalUrl.value); copied = true; setTimeout(() => copied = false, 2000)"
                        class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors"
                        :class="copied ? '{{ $copiedColor }}' : '{{ $btnSecondary }}'">
                    <span x-text="copied ? 'Tersalin' : 'Salin'">Salin</span>
                </button>
                @if(!empty($portalLink['wa_url']))
                    <a href="{{ $portalLink['wa_url'] }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-[#25D366] text-white text-xs font-semibold flex items-center gap-1.5 hover:bg-[#1DA851] transition-colors">
                        <i class="ph-bold ph-whatsapp-logo text-sm"></i>
                        <span>Kirim WA</span>
                    </a>
                @endif
                <button @click="show = false" class="p-1 {{ $closeColor }}">
                    <i class="ph-bold ph-x text-sm"></i>
                </button>
            </div>
        </div>
    @endif

    {{-- ============================================================
         MAIN WORKSPACE CARD
        ============================================================ --}}
    <div class="bg-white border border-slate-200/90 rounded-2xl shadow-sm overflow-hidden">

        {{-- Filter & Search Toolbar --}}
        <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex flex-col gap-4">

            {{-- Direct Clickable Category Tabs (Fast 1-Click Switching) --}}
            <div class="flex items-center gap-2 overflow-x-auto hide-scrollbar">
                @foreach ($tabs as $id => $t)
                    @php $isActive = ($activeTabId === $id); @endphp
                    <a href="?tab={{ $id }}&posyandu_id={{ urlencode($filters['posyandu_id']) }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold border whitespace-nowrap transition-all {{ $isActive ? $t['pillActive'] : 'bg-white text-slate-600 border-slate-200 hover:border-emerald-300 hover:text-emerald-700' }}">
                        <i class="{{ $isActive ? 'ph-fill' : 'ph-bold' }} {{ $t['icon'] }} text-sm"></i>
                        <span>{{ $t['label'] }}</span>
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold tabular-nums {{ $isActive ? $t['badgeActive'] : $t['badgeIdle'] }}">
                            {{ $t['count'] }}
                        </span>
                    </a>
                @endforeach
            </div>

            {{-- Search & Posyandu Selector Row --}}
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 flex-1">
                    <div class="relative flex-1 max-w-md">
                        <i class="ph-bold ph-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="text"
                               x-model="search"
                               placeholder="Cari nama balita, NIK, kader, atau posyandu..."
                               class="w-full h-10 pl-10 pr-8 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-800 placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/12 shadow-sm transition-all">
                        <button type="button"
                                x-show="search.length > 0"
                                @click="search = ''"
                                style="display: none;"
                                class="absolute right-1.5 top-1/2 -translate-y-1/2 w-7 h-7 flex items-center justify-center text-slate-400 hover:text-slate-700 transition-colors">
                            <i class="ph-bold ph-x text-xs"></i>
                        </button>
                    </div>

                    <span x-show="search.trim().length > 0"
                          style="display: none;"
                          class="text-[11px] font-bold text-emerald-800 bg-emerald-50 px-2.5 py-1.5 rounded-lg border border-emerald-200 shrink-0">
                        <span x-text="matchCount"></span> ditemukan
                    </span>
                </div>

                {{-- Posyandu Dropdown --}}
                <div class="w-full sm:w-64 shrink-0">
                    <form action="{{ route('puskesmas.validasi') }}" method="GET" id="posyanduForm">
                        <input type="hidden" name="tab" value="{{ $filters['tab'] }}">
                        <input type="hidden" name="posyandu_id" id="posyanduInput" value="{{ $filters['posyandu_id'] }}">

                        <div x-data="{ open: false }" class="relative w-full" @click.outside="open = false">
                            <button type="button" @click="open = !open"
                                    class="flex items-center justify-between w-full h-10 px-3.5 bg-white border border-slate-200 hover:border-emerald-300 rounded-xl text-xs font-bold text-slate-700 shadow-sm focus:outline-none focus:ring-4 focus:ring-emerald-500/12 transition-all">
                                <span class="truncate flex items-center gap-2">
                                    <i class="ph-fill ph-map-pin text-emerald-600 text-sm shrink-0"></i>
                                    <span class="truncate">{{ $filters['posyandu_id'] ?: 'Semua Posyandu' }}</span>
                                </span>
                                <i class="ph-bold ph-caret-down text-slate-400 text-xs shrink-0 ml-1"></i>
                            </button>

                            <div x-show="open"
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 style="display: none;"
                                 class="absolute right-0 top-full mt-1.5 w-full bg-white border border-slate-200 rounded-xl shadow-xl z-30 py-1 max-h-60 overflow-y-auto">

                                <button type="button"
                                        @click="document.getElementById('posyanduInput').value = ''; document.getElementById('posyanduForm').submit();"
                                        class="w-full text-left px-4 py-2 text-xs hover:bg-emerald-50/60 transition-colors {{ empty($filters['posyandu_id']) ? 'font-extrabold text-emerald-700 bg-emerald-50/70' : 'font-semibold text-slate-700' }}">
                                    Semua Posyandu
                                </button>

                                @foreach ($posyandus as $p)
                                    <button type="button"
                                            @click="document.getElementById('posyanduInput').value = '{{ $p['nama'] }}'; document.getElementById('posyanduForm').submit();"
                                            class="w-full text-left px-4 py-2 text-xs hover:bg-emerald-50/60 transition-colors border-t border-slate-100 {{ $filters['posyandu_id'] === $p['nama'] ? 'font-extrabold text-emerald-700 bg-emerald-50/70' : 'font-semibold text-slate-700' }}">
                                        {{ $p['nama'] }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Work Queue Table --}}
        <div class="w-full">
            @if(count($children) > 0)
                {{-- Desktop Table View --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200/80 bg-slate-50/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                <th class="py-3.5 px-5">Identitas Balita</th>
                                <th class="py-3.5 px-3 text-center">Antropometri &amp; Z-Score</th>
                                <th class="py-3.5 px-3 text-center">Hasil Analisis WHO</th>
                                <th class="py-3.5 px-3">Posyandu &amp; Kader</th>
                                <th class="py-3.5 px-5 text-right">Validasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @foreach($children as $child)
                                @php
                                    $isDanger  = ($child['statusType'] === 'danger');
                                    $isWarning = ($child['statusType'] === 'warning');
                                    $isBoy     = ($child['gender'] === 'Laki-laki');

                                    $avatarClass = $isBoy
                                        ? 'bg-sky-50 text-sky-700 border-sky-200/80'
                                        : 'bg-pink-50 text-pink-700 border-pink-200/80';

                                    $pillCls = $isDanger
                                        ? 'bg-rose-50 text-rose-700 border-rose-200'
                                        : ($isWarning ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200');
                                    $dotCls = $isDanger ? 'bg-rose-500' : ($isWarning ? 'bg-amber-500' : 'bg-emerald-500');
                                @endphp
                                <tr x-show="matches('{{ addslashes($child['name']) }}', '{{ $child['nik'] }}', '{{ addslashes($child['kader']) }}', '{{ addslashes($child['posyandu']) }}')"
                                    class="hover:bg-emerald-50/35 transition-colors group">

                                    {{-- Col 1: Identity --}}
                                    <td class="py-4 px-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl {{ $avatarClass }} border flex items-center justify-center font-extrabold text-sm shrink-0">
                                                {{ substr($child['name'], 0, 1) }}
                                            </div>
                                            <div class="min-w-0">
                                                <div class="flex items-center gap-1.5 flex-wrap">
                                                    <span class="text-sm font-bold text-slate-900 group-hover:text-emerald-700 transition-colors truncate">
                                                        {{ $child['name'] }}
                                                    </span>
                                                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-md border shrink-0 {{ $isBoy ? 'bg-sky-50 text-sky-700 border-sky-200/70' : 'bg-pink-50 text-pink-700 border-pink-200/70' }}">
                                                        {{ $isBoy ? 'L' : 'P' }} &bull; {{ $child['age'] }}
                                                    </span>
                                                </div>
                                                <div class="text-[11px] text-slate-400 truncate mt-0.5">
                                                    NIK: <span class="text-slate-600 font-medium tabular-nums">{{ $child['nik'] ? mask_sensitive($child['nik']) : '-' }}</span> &bull; Ibu: <span class="text-slate-600 font-medium">{{ $child['parent'] ?: '-' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Col 2: Anthropometry --}}
                                    <td class="py-4 px-3 text-center">
                                        <div class="inline-flex items-center gap-3 px-3 py-1.5 bg-slate-50 border border-slate-200/70 rounded-xl text-xs whitespace-nowrap">
                                            <div class="text-left">
                                                <span class="block text-[9px] font-bold text-slate-400 uppercase leading-none mb-0.5">BB</span>
                                                <span class="font-extrabold text-slate-800 tabular-nums">{{ $child['bb'] }}<span class="text-slate-400 font-normal text-[10px] ml-0.5">kg</span></span>
                                            </div>
                                            <div class="w-px h-5 bg-slate-200"></div>
                                            <div class="text-left">
                                                <span class="block text-[9px] font-bold text-slate-400 uppercase leading-none mb-0.5">TB</span>
                                                <span class="font-extrabold text-slate-800 tabular-nums">{{ $child['tb'] }}<span class="text-slate-400 font-normal text-[10px] ml-0.5">cm</span></span>
                                            </div>
                                            @if(!empty($child['value']))
                                                <div class="w-px h-5 bg-slate-200"></div>
                                                <div class="text-left">
                                                    <span class="block text-[9px] font-bold text-slate-400 uppercase leading-none mb-0.5">Z TB/U</span>
                                                    <span class="font-extrabold tabular-nums {{ $isDanger ? 'text-rose-600' : ($isWarning ? 'text-amber-600' : 'text-emerald-700') }}">
                                                        {{ $child['value'] }}
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                    </td>

                                    {{-- Col 3: Status Gizi Pill --}}
                                    <td class="py-4 px-3 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border {{ $pillCls }} text-[11px] font-bold">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $dotCls }}"></span>
                                            {{ $child['statusLabel'] }}
                                        </span>
                                        @if(!empty($child['rekomendasi_pmt']))
                                            <span class="block text-[10px] text-slate-500 font-semibold mt-1">PMT: {{ $child['rekomendasi_pmt'] }}</span>
                                        @endif
                                    </td>

                                    {{-- Col 4: Posyandu & Kader --}}
                                    <td class="py-4 px-3">
                                        <div class="text-xs">
                                            <div class="font-bold text-slate-800 flex items-center gap-1.5">
                                                <i class="ph-fill ph-map-pin text-emerald-500 text-xs shrink-0"></i>
                                                <span class="truncate max-w-[155px]">{{ $child['posyandu'] }}</span>
                                            </div>
                                            <div class="text-slate-500 text-[11px] mt-0.5 truncate max-w-[155px]">
                                                {{ $child['kader'] }} &bull; {{ $child['date'] }}
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Col 5: Action --}}
                                    <td class="py-4 px-5 text-right whitespace-nowrap">
                                        <a href="{{ route('puskesmas.validasi.review', $child['id']) }}"
                                           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm active:scale-95 transition-all group/btn">
                                            <span>Tinjau</span>
                                            <i class="ph-bold ph-arrow-right text-xs group-hover/btn:translate-x-0.5 transition-transform"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Card View --}}
                <div class="md:hidden divide-y divide-slate-100">
                    @foreach($children as $child)
                        @php
                            $isDanger  = ($child['statusType'] === 'danger');
                            $isWarning = ($child['statusType'] === 'warning');
                            $isBoy     = ($child['gender'] === 'Laki-laki');
                            $avatarClass = $isBoy ? 'bg-sky-50 text-sky-700 border-sky-200/80' : 'bg-pink-50 text-pink-700 border-pink-200/80';
                            $pillCls = $isDanger
                                ? 'bg-rose-50 text-rose-700 border-rose-200'
                                : ($isWarning ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200');
                        @endphp
                        <div x-show="matches('{{ addslashes($child['name']) }}', '{{ $child['nik'] }}', '{{ addslashes($child['kader']) }}', '{{ addslashes($child['posyandu']) }}')"
                             class="p-4 hover:bg-emerald-50/30 transition-colors flex flex-col gap-3">

                            <div class="flex justify-between items-start gap-2">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-xl {{ $avatarClass }} border flex items-center justify-center font-extrabold text-sm shrink-0">
                                        {{ substr($child['name'], 0, 1) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-bold text-slate-900 text-sm truncate">{{ $child['name'] }}</div>
                                        <div class="text-[11px] text-slate-500 mt-0.5 truncate tabular-nums">NIK: {{ $child['nik'] ? mask_sensitive($child['nik']) : '-' }}</div>
                                    </div>
                                </div>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-md border shrink-0 {{ $isBoy ? 'bg-sky-50 text-sky-700 border-sky-200/70' : 'bg-pink-50 text-pink-700 border-pink-200/70' }}">
                                    {{ $isBoy ? 'L' : 'P' }} &bull; {{ $child['age'] }}
                                </span>
                            </div>

                            <div class="bg-slate-50 border border-slate-200/70 rounded-xl p-3 flex flex-col gap-2">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <span class="block text-[9px] font-bold text-slate-400 uppercase">Berat</span>
                                        <span class="font-extrabold text-slate-800 text-xs tabular-nums">{{ $child['bb'] }} kg</span>
                                    </div>
                                    <div>
                                        <span class="block text-[9px] font-bold text-slate-400 uppercase">Tinggi</span>
                                        <span class="font-extrabold text-slate-800 text-xs tabular-nums">{{ $child['tb'] }} cm</span>
                                    </div>
                                    @if(!empty($child['value']))
                                    <div>
                                        <span class="block text-[9px] font-bold text-slate-400 uppercase">Z TB/U</span>
                                        <span class="font-extrabold text-xs tabular-nums {{ $isDanger ? 'text-rose-600' : ($isWarning ? 'text-amber-600' : 'text-emerald-700') }}">{{ $child['value'] }}</span>
                                    </div>
                                    @endif
                                    <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-bold {{ $pillCls }}">{{ $child['statusLabel'] }}</span>
                                </div>
                                @if(!empty($child['rekomendasi_pmt']))
                                    <div class="text-[10px] text-slate-500 font-semibold border-t border-slate-200/70 pt-1.5">
                                        Rekomendasi PMT: {{ $child['rekomendasi_pmt'] }}
                                    </div>
                                @endif
                            </div>

                            <div class="flex items-center justify-between pt-1 gap-2">
                                <div class="text-[11px] text-slate-500 min-w-0">
                                    <div class="flex items-center gap-1 font-semibold text-slate-700 truncate">
                                        <i class="ph-fill ph-map-pin text-emerald-500"></i> <span class="truncate">{{ $child['posyandu'] }}</span>
                                    </div>
                                    <div class="truncate mt-0.5">{{ $child['date'] }}</div>
                                </div>
                                <a href="{{ route('puskesmas.validasi.review', $child['id']) }}"
                                   class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 shadow-sm active:scale-95 transition-all shrink-0">
                                    Tinjau <i class="ph-bold ph-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

            @else
                {{-- Empty State --}}
                <div class="py-20 px-6 text-center flex flex-col items-center">
                    <div class="w-16 h-16 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center mb-4">
                        <i class="ph-bold ph-check-circle text-3xl"></i>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-800 tracking-tight">Semua Antrean Selesai!</h3>
                    <p class="text-sm text-slate-500 mt-1.5 max-w-sm mx-auto leading-relaxed">
                        Tidak ada data pengukuran yang menunggu validasi pada kategori ini.
                    </p>
                    <div class="mt-5">
                        <a href="{{ route('puskesmas.validasi') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition-all">
                            <i class="ph-bold ph-arrows-clockwise"></i> Muat Ulang Filter
                        </a>
                    </div>
                </div>
            @endif
        </div>

        {{-- Footer Info Count --}}
        @if(count($children) > 0)
            <div class="px-6 py-3.5 border-t border-slate-100 bg-slate-50/60 flex items-center justify-between text-xs text-slate-500 font-medium">
                <span>Menampilkan <strong class="text-slate-700">{{ count($children) }}</strong> data antrean validasi</span>
                <span class="text-slate-400">Puskesmas NutriGen</span>
            </div>
        @endif

    </div>

</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('validationQueue', () => ({
            search: '',
            selectedPosyandu: '{{ $filters['posyandu_id'] }}',
            items: @json($searchableItems),
            get matchCount() {
                if (!this.search.trim()) return {{ count($children) }};
                const q = this.search.toLowerCase();
                return this.items.filter(i => i.searchStr.includes(q)).length;
            },
            matches(name, nik, kader, posyandu) {
                if (!this.search.trim()) return true;
                const q = this.search.toLowerCase();
                return (name || '').toLowerCase().includes(q) ||
                       (nik || '').toLowerCase().includes(q) ||
                       (kader || '').toLowerCase().includes(q) ||
                       (posyandu || '').toLowerCase().includes(q);
            }
        }));
    });
</script>
@endpush
