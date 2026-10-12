<div class="max-w-6xl mx-auto px-4 py-8 space-y-8">

    {{-- Header dengan Status Bisnis & Tujuan --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-gray-100 pb-6">
        <div class="space-y-1">
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="font-display text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">Dashboard Utama</h1>
                @if ($activeGoal)
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50/80 border border-blue-100 text-blue-700 text-xs font-semibold shadow-xs">
                        <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                        <span>Target: {{ $activeGoal }}</span>
                    </div>
                @endif
            </div>
            @if ($passport)
                <p class="text-sm text-gray-500">
                    <span class="font-semibold text-gray-800">{{ $passport->business_name }}</span> &bull; <span
                        class="text-gray-600">{{ $passport->business_type }}</span>
                </p>
            @endif
        </div>

        <div>
            @if (!$passport)
                <a href="{{ route('passport.index') }}">
                    <button type="button"
                        class="w-full sm:w-auto bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl px-5 py-2.5 text-xs font-semibold shadow-md shadow-blue-500/20 inline-flex items-center justify-center gap-2 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Atur Profil Bisnis</span>
                    </button>
                </a>
            @else
                <a href="{{ route('snapshot.create') }}">
                    <button type="button"
                        class="w-full sm:w-auto bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl px-5 py-2.5 text-xs font-semibold shadow-md shadow-blue-500/20 inline-flex items-center justify-center gap-2 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                        </svg>
                        <span>Update Data Penjualan</span>
                    </button>
                </a>
            @endif
        </div>
    </div>

    @if ($passport)
        {{-- Stats Grid Utama --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <!-- Kartu Revenue -->
            <div
                class="p-6 md:col-span-2 rounded-2xl border border-gray-100 bg-gradient-to-br from-white to-blue-50/20 shadow-sm flex flex-col justify-between relative overflow-hidden">
                <div
                    class="absolute right-4 top-4 w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center opacity-80">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Keseluruhan
                        Revenue</span>
                    <div class="kpi-number text-3xl sm:text-4xl font-extrabold text-gray-900 mt-2 tracking-tight">
                        Rp{{ number_format($passport->snapshots()->sum('revenue'), 0, ',', '.') }}
                    </div>
                </div>
            </div>

            <!-- Kartu Pesanan -->
            <div
                class="p-6 rounded-2xl border border-gray-100 bg-white shadow-sm flex flex-col justify-between relative overflow-hidden">
                <div
                    class="absolute right-4 top-4 w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center opacity-80">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Pesanan
                        Masuk</span>
                    <div class="kpi-number text-3xl font-extrabold text-gray-900 mt-2 tracking-tight">
                        {{ number_format($passport->snapshots()->sum('total_orders')) }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Timeline Plan Action — Horizontal Roadmap --}}
        @if (count($timelineSteps) > 0)
            <div class="p-6 sm:p-8 rounded-2xl border border-gray-100 bg-white shadow-sm space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-display text-base font-semibold text-gray-900">Timeline Plan Action</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Langkah strategis AI untuk pertumbuhan bisnismu.</p>
                    </div>
                    <a href="{{ route('action-plan.index') }}"
                        class="text-xs font-semibold text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-xl transition-colors">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto pb-3 pt-2">
                    <div class="flex items-start min-w-max">
                        @foreach ($timelineSteps as $index => $step)
                            <div class="flex items-start">
                                {{-- Connector Line --}}
                                @if ($index > 0)
                                    <div
                                        class="w-12 h-0.5 bg-gray-200 mt-4 shrink-0 {{ $step['status'] === 'pending' ? 'opacity-40' : 'bg-blue-500' }}">
                                    </div>
                                @endif

                                <div class="flex flex-col items-center w-36 shrink-0 text-center px-1">
                                    <div @class([
                                        'w-9 h-9 rounded-full flex items-center justify-center border-2 text-xs font-bold shrink-0 z-10 shadow-xs',
                                        'bg-emerald-500 border-emerald-500 text-white shadow-emerald-500/20' =>
                                            $step['status'] === 'done',
                                        'bg-blue-600 border-blue-600 text-white shadow-blue-500/30 animate-pulse' =>
                                            $step['status'] === 'today',
                                        'bg-white border-gray-200 text-gray-400' => $step['status'] === 'pending',
                                    ])>
                                        @if ($step['status'] === 'done')
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="3">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        @else
                                            {{ $index + 1 }}
                                        @endif
                                    </div>

                                    <div class="mt-3 space-y-1 w-full">
                                        <div class="text-xs font-semibold text-gray-800 leading-snug line-clamp-2">
                                            {{ $step['title'] }}
                                        </div>
                                        <div class="text-[10px] text-gray-400 font-medium">
                                            {{ \Carbon\Carbon::parse($step['date'])->format('d M Y') }}
                                        </div>
                                        <div class="pt-1">
                                            @if ($step['status'] === 'done')
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700">
                                                    Selesai
                                                </span>
                                            @elseif ($step['status'] === 'today')
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-100">
                                                    Hari Ini
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-gray-50 text-gray-500">
                                                    Berikutnya
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        {{-- Riwayat Diagnosis Terbaru --}}
        @if ($recentDiagnoses->count() > 0)
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-display text-base font-semibold text-gray-900">Riwayat Diagnosis AI</h2>
                        <p class="text-xs text-gray-500">Hasil evaluasi strategi dan analisis performa terakhir.</p>
                    </div>
                    <a href="{{ route('diagnosis.history') }}"
                        class="text-xs font-semibold text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-xl transition-colors">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach ($recentDiagnoses as $diagnosis)
                        <a href="{{ route('diagnosis.show', $diagnosis) }}" wire:navigate class="block h-full">
                            <div
                                class="p-5 rounded-2xl border border-gray-100 bg-white shadow-sm hover:shadow-md hover:border-blue-200 transition-all flex flex-col justify-between h-full space-y-4">
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <span
                                            class="text-[11px] font-bold text-blue-600 uppercase tracking-wider bg-blue-50 px-2.5 py-1 rounded-lg">
                                            {{ $diagnosis->growthGoal->goal_type ?? 'Diagnosis Bisnis' }}
                                        </span>
                                        @if ($diagnosis->status === 'completed')
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700">
                                                Selesai
                                            </span>
                                        @elseif ($diagnosis->status === 'processing')
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700">
                                                Diproses
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-red-50 text-red-700">
                                                Gagal
                                            </span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-gray-400 font-medium">
                                        {{ $diagnosis->created_at->format('d M Y, H:i') }}
                                    </div>

                                    @if ($diagnosis->status === 'completed' && ($diagnosis->business_diagnosis || $diagnosis->summary_diagnosis))
                                        <p class="text-xs text-gray-600 line-clamp-3 leading-relaxed pt-1">
                                            {{ strip_tags($diagnosis->business_diagnosis ?? $diagnosis->summary_diagnosis) }}
                                        </p>
                                    @elseif ($diagnosis->status === 'processing')
                                        <p class="text-xs text-gray-400 italic pt-1">
                                            Analisis sedang berjalan, klik untuk melihat...
                                        </p>
                                    @endif
                                </div>

                                <div
                                    class="flex items-center justify-between pt-3 border-t border-gray-50 text-xs font-semibold text-blue-600">
                                    <span>Buka Detail</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    @else
        {{-- Empty State (Belum Ada Profil Bisnis) --}}
        <div
            class="p-12 sm:p-16 text-center rounded-3xl border-2 border-dashed border-gray-200 bg-white shadow-sm max-w-2xl mx-auto space-y-5">
            <div
                class="w-16 h-16 rounded-2xl bg-blue-600 text-white flex items-center justify-center mx-auto shadow-lg shadow-blue-500/30">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <div class="space-y-2">
                <h2 class="font-display text-xl sm:text-2xl font-bold text-gray-900">
                    Selamat Datang di Kawan Bisnis!
                </h2>
                <p class="text-sm text-gray-500 max-w-md mx-auto leading-relaxed">
                    AI Growth Team Anda sudah siap membantu meningkatkan omzet. Mulai dengan melengkapi profil identitas
                    bisnis Anda.
                </p>
            </div>
            <div class="pt-2">
                <a href="{{ route('passport.index') }}">
                    <button type="button"
                        class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl px-8 py-3 text-xs font-semibold shadow-md shadow-blue-500/20 inline-flex items-center gap-2 transition-all">
                        <span>Mulai Atur Profil Bisnis</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </a>
            </div>
        </div>
    @endif
</div>
