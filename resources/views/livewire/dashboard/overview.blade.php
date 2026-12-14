<div class="mx-auto w-full max-w-6xl space-y-6">

    {{-- Header: business identity, active goal, primary action --}}
    <div class="flex flex-col justify-between gap-4 border-b border-kb-border pb-6 md:flex-row md:items-center">
        <div class="space-y-1.5">
            <p class="text-sm text-kb-text-muted">Halo, {{ auth()->user()->name }} 👋</p>
            <h1 class="font-display text-2xl font-bold tracking-tight text-kb-text-primary sm:text-3xl">
                {{ $passport?->business_name ?? 'Dashboard Utama' }}
            </h1>
            @if ($passport)
                <div class="flex flex-wrap items-center gap-2 text-sm text-kb-text-muted">
                    <span>{{ $passport->business_type }}</span>
                    @if ($activeGoal)
                        <span aria-hidden="true">&bull;</span>
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full border border-blue-100 bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700">
                            <flux:icon name="flag" class="size-3.5" />
                            Tujuan Bisnis: {{ $activeGoal }}
                        </span>
                    @endif
                </div>
            @endif
        </div>

        @if ($passport)
            <a href="{{ route('snapshot.create') }}" wire:navigate
                class="btn-gradient-primary inline-flex w-full items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold text-white shadow-md transition-opacity hover:opacity-90 sm:w-auto">
                <flux:icon name="sparkles" class="size-4" />
                Mulai Diagnosis Baru
            </a>
        @endif
    </div>

    @if ($passport)
        {{-- Running diagnosis banner --}}
        @if ($processingDiagnosis)
            <a href="{{ route('diagnosis.show', $processingDiagnosis) }}" wire:navigate
                class="flex items-center gap-4 rounded-2xl border border-amber-200 bg-amber-50 p-4 transition-colors hover:bg-amber-100/70">
                <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-amber-100">
                    <flux:icon name="arrow-path" class="size-5 animate-spin text-amber-700" />
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-amber-900">AI Growth Team sedang menganalisis bisnis Anda</p>
                    <p class="text-xs text-amber-800">Biasanya selesai dalam 1–3 menit. Klik untuk melihat progresnya.</p>
                </div>
                <flux:icon name="chevron-right" class="size-5 shrink-0 text-amber-700" />
            </a>
        @endif

        {{-- Getting-started checklist until the first full loop is done --}}
        @unless ($hasCompletedDiagnosis && $hasCheckIn)
            @php
                $onboarding = [
                    ['done' => true, 'title' => 'Lengkapi profil bisnis', 'hint' => 'Sudah selesai.', 'route' => 'passport.index', 'cta' => 'Ubah'],
                    ['done' => $latestSnapshot !== null, 'title' => 'Isi data penjualan & tujuan', 'hint' => 'Omzet, jumlah pesanan, dan target Anda.', 'route' => 'snapshot.create', 'cta' => 'Isi Data'],
                    ['done' => $hasCompletedDiagnosis, 'title' => 'Dapatkan diagnosis AI', 'hint' => '4 agen AI menganalisis dan menyusun 3 rekomendasi.', 'route' => 'diagnosis.history', 'cta' => 'Lihat'],
                    ['done' => $hasCheckIn, 'title' => 'Jalankan & tandai action plan', 'hint' => 'Laporkan hasilnya agar AI makin pintar.', 'route' => 'action-plan.index', 'cta' => 'Buka'],
                ];
                $doneCount = collect($onboarding)->where('done', true)->count();
                $nextIndex = collect($onboarding)->search(fn ($item) => ! $item['done']);
            @endphp
            <section class="rounded-2xl border border-kb-border bg-white p-5 shadow-sm sm:p-6" aria-labelledby="onboarding-heading">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <div>
                        <h2 id="onboarding-heading" class="font-display text-base font-semibold text-kb-text-primary">Langkah Memulai</h2>
                        <p class="text-xs text-kb-text-muted">{{ $doneCount }} dari {{ count($onboarding) }} langkah selesai</p>
                    </div>
                    <div class="h-2 w-28 overflow-hidden rounded-full bg-zinc-100" role="progressbar"
                        aria-valuenow="{{ $doneCount }}" aria-valuemin="0" aria-valuemax="{{ count($onboarding) }}">
                        <div class="h-full rounded-full bg-emerald-500" style="width: {{ ($doneCount / count($onboarding)) * 100 }}%"></div>
                    </div>
                </div>
                <ol class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($onboarding as $index => $item)
                        <li @class([
                            'flex flex-col gap-2 rounded-xl border p-4',
                            'border-emerald-200 bg-emerald-50/60' => $item['done'],
                            'border-kb-blue-electric/30 bg-blue-50/60 ring-2 ring-kb-blue-electric/10' => $index === $nextIndex,
                            'border-kb-border bg-kb-surface-2' => ! $item['done'] && $index !== $nextIndex,
                        ])>
                            <div class="flex items-center gap-2">
                                <span @class([
                                    'flex size-6 shrink-0 items-center justify-center rounded-full text-xs font-bold',
                                    'bg-emerald-500 text-white' => $item['done'],
                                    'bg-kb-blue-electric text-white' => ! $item['done'] && $index === $nextIndex,
                                    'bg-zinc-200 text-zinc-600' => ! $item['done'] && $index !== $nextIndex,
                                ])>
                                    @if ($item['done'])
                                        <flux:icon name="check" class="size-3.5" />
                                    @else
                                        {{ $index + 1 }}
                                    @endif
                                </span>
                                <span class="text-sm font-semibold text-kb-text-primary">{{ $item['title'] }}</span>
                            </div>
                            <p class="text-xs leading-relaxed text-kb-text-muted">{{ $item['hint'] }}</p>
                            @if ($index === $nextIndex)
                                <a href="{{ route($item['route']) }}" wire:navigate
                                    class="mt-auto inline-flex items-center gap-1 text-xs font-semibold text-kb-blue-electric hover:underline">
                                    {{ $item['cta'] }} <span aria-hidden="true">&rarr;</span>
                                </a>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </section>
        @endunless

        {{-- KPI cards: latest period, compared to the previous one --}}
        @if ($latestSnapshot)
            @php
                $kpis = [
                    ['label' => 'Omzet', 'value' => 'Rp' . number_format((float) $latestSnapshot->revenue, 0, ',', '.'), 'change' => $this->changePercent('revenue'), 'icon' => 'banknotes'],
                    ['label' => 'Jumlah Pesanan', 'value' => number_format($latestSnapshot->total_orders, 0, ',', '.'), 'change' => $this->changePercent('total_orders'), 'icon' => 'shopping-bag'],
                    ['label' => 'Rata-rata Nilai Pesanan', 'value' => 'Rp' . number_format((float) $latestSnapshot->average_order_value, 0, ',', '.'), 'change' => $this->changePercent('average_order_value'), 'icon' => 'receipt-percent'],
                ];
            @endphp
            <section aria-labelledby="kpi-heading" class="space-y-3">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <h2 id="kpi-heading" class="font-display text-base font-semibold text-kb-text-primary">Performa Periode Terakhir</h2>
                    <p class="text-xs text-kb-text-muted">
                        {{ $latestSnapshot->period_start->translatedFormat('d M Y') }} –
                        {{ $latestSnapshot->period_end->translatedFormat('d M Y') }}
                    </p>
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    @foreach ($kpis as $kpi)
                        <div class="rounded-2xl border border-kb-border bg-white p-5 shadow-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold uppercase tracking-wider text-kb-text-muted">{{ $kpi['label'] }}</span>
                                <flux:icon name="{{ $kpi['icon'] }}" class="size-5 text-kb-blue-electric/60" />
                            </div>
                            <div class="kpi-number mt-2 text-2xl font-extrabold tracking-tight text-kb-text-primary sm:text-3xl">
                                {{ $kpi['value'] }}
                            </div>
                            @if ($kpi['change'] !== null)
                                <p @class([
                                    'mt-1 text-xs font-semibold',
                                    'text-emerald-600' => $kpi['change'] >= 0,
                                    'text-red-600' => $kpi['change'] < 0,
                                ])>
                                    {{ $kpi['change'] >= 0 ? '▲' : '▼' }}
                                    {{ number_format(abs($kpi['change']), 1, ',', '.') }}%
                                    <span class="font-normal text-kb-text-muted">dibanding periode sebelumnya</span>
                                </p>
                            @else
                                <p class="mt-1 text-xs text-kb-text-faint">Belum ada periode pembanding</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Action-plan roadmap from the latest completed diagnosis --}}
        @if (count($timelineSteps) > 0)
            <section class="space-y-5 rounded-2xl border border-kb-border bg-white p-5 shadow-sm sm:p-6" aria-labelledby="timeline-heading">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 id="timeline-heading" class="font-display text-base font-semibold text-kb-text-primary">Jadwal Action Plan</h2>
                        <p class="mt-0.5 text-xs text-kb-text-muted">Langkah dari diagnosis terakhir. Geser ke samping untuk melihat semua.</p>
                    </div>
                    <a href="{{ route('action-plan.index') }}" wire:navigate
                        class="shrink-0 rounded-xl bg-blue-50 px-3 py-2 text-xs font-semibold text-kb-blue-electric transition-colors hover:bg-blue-100">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto pb-3 pt-1">
                    <ol class="flex min-w-max items-start">
                        @foreach ($timelineSteps as $index => $step)
                            <li class="flex items-start">
                                @if ($index > 0)
                                    <div @class([
                                        'mt-4 h-0.5 w-10 shrink-0',
                                        'bg-emerald-400' => $step['status'] === 'done',
                                        'bg-zinc-200' => $step['status'] !== 'done',
                                    ])></div>
                                @endif

                                <div class="flex w-36 shrink-0 flex-col items-center px-1 text-center">
                                    <div @class([
                                        'z-10 flex size-9 shrink-0 items-center justify-center rounded-full border-2 text-xs font-bold',
                                        'border-emerald-500 bg-emerald-500 text-white' => $step['status'] === 'done',
                                        'border-kb-blue-electric bg-kb-blue-electric text-white ring-4 ring-kb-blue-electric/15' => $step['status'] === 'today',
                                        'border-amber-400 bg-amber-50 text-amber-700' => $step['status'] === 'overdue',
                                        'border-zinc-200 bg-white text-zinc-400' => $step['status'] === 'pending',
                                    ])>
                                        @if ($step['status'] === 'done')
                                            <flux:icon name="check" class="size-4" />
                                        @else
                                            {{ $index + 1 }}
                                        @endif
                                    </div>

                                    <div class="mt-3 w-full space-y-1">
                                        <div class="line-clamp-2 text-xs font-semibold leading-snug text-kb-text-primary">{{ $step['title'] }}</div>
                                        <div class="text-[11px] font-medium text-kb-text-muted">
                                            {{ \Carbon\Carbon::parse($step['date'])->translatedFormat('D, d M') }}
                                        </div>
                                        @php
                                            $badge = match ($step['status']) {
                                                'done' => ['Selesai', 'bg-emerald-50 text-emerald-700'],
                                                'today' => ['Hari Ini', 'bg-blue-50 text-kb-blue-electric'],
                                                'overdue' => ['Terlewat', 'bg-amber-50 text-amber-700'],
                                                default => ['Akan Datang', 'bg-zinc-100 text-zinc-600'],
                                            };
                                        @endphp
                                        <span class="inline-flex rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $badge[1] }}">{{ $badge[0] }}</span>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </section>
        @endif

        {{-- Recent diagnoses --}}
        @if ($recentDiagnoses->count() > 0)
            <section class="space-y-3" aria-labelledby="recent-heading">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 id="recent-heading" class="font-display text-base font-semibold text-kb-text-primary">Diagnosis Terbaru</h2>
                        <p class="text-xs text-kb-text-muted">Hasil analisis AI Growth Team untuk bisnis Anda.</p>
                    </div>
                    <a href="{{ route('diagnosis.history') }}" wire:navigate
                        class="shrink-0 rounded-xl bg-blue-50 px-3 py-2 text-xs font-semibold text-kb-blue-electric transition-colors hover:bg-blue-100">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    @foreach ($recentDiagnoses as $diagnosis)
                        <a href="{{ route('diagnosis.show', $diagnosis) }}" wire:navigate
                            class="flex h-full flex-col justify-between gap-4 rounded-2xl border border-kb-border bg-white p-5 shadow-sm transition-all hover:border-blue-200 hover:shadow-md">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="rounded-lg bg-blue-50 px-2.5 py-1 text-[11px] font-bold text-kb-blue-electric">
                                        {{ $diagnosis->growthGoal?->goalLabel() ?? 'Diagnosis Bisnis' }}
                                    </span>
                                    <x-diagnosis-status-badge :status="$diagnosis->status" />
                                </div>
                                <div class="text-xs font-medium text-kb-text-muted">
                                    {{ $diagnosis->created_at->translatedFormat('d M Y, H:i') }}
                                </div>

                                @if ($diagnosis->status === 'completed' && ($diagnosis->business_diagnosis || $diagnosis->summary_diagnosis))
                                    <p class="line-clamp-3 pt-1 text-sm leading-relaxed text-kb-text-secondary">
                                        {{ strip_tags($diagnosis->business_diagnosis ?? $diagnosis->summary_diagnosis) }}
                                    </p>
                                @elseif ($diagnosis->status === 'processing')
                                    <p class="pt-1 text-sm italic text-kb-text-muted">Analisis sedang berjalan…</p>
                                @else
                                    <p class="pt-1 text-sm text-red-700">Analisis gagal. Buka untuk mencoba lagi.</p>
                                @endif
                            </div>

                            <div class="flex items-center justify-between border-t border-kb-border-subtle pt-3 text-xs font-semibold text-kb-blue-electric">
                                <span>Buka Detail</span>
                                <flux:icon name="chevron-right" class="size-4" />
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    @else
        {{-- Empty state: no business profile yet --}}
        <div class="mx-auto max-w-2xl space-y-5 rounded-3xl border-2 border-dashed border-kb-border bg-white p-10 text-center shadow-sm sm:p-14">
            <div class="mx-auto flex size-16 items-center justify-center rounded-2xl bg-kb-blue-electric text-white shadow-lg">
                <flux:icon name="building-storefront" class="size-8" />
            </div>
            <div class="space-y-2">
                <h2 class="font-display text-xl font-bold text-kb-text-primary sm:text-2xl">Selamat Datang di Kawan Bisnis!</h2>
                <p class="mx-auto max-w-md text-sm leading-relaxed text-kb-text-muted">
                    AI Growth Team Anda siap membantu meningkatkan omzet. Hanya 3 langkah: isi profil bisnis,
                    masukkan data penjualan, lalu terima diagnosis dan rencana aksi.
                </p>
            </div>
            <a href="{{ route('passport.index') }}" wire:navigate
                class="btn-gradient-primary inline-flex items-center gap-2 rounded-xl px-8 py-3 text-sm font-semibold text-white shadow-md transition-opacity hover:opacity-90">
                Mulai Atur Profil Bisnis
                <flux:icon name="arrow-right" class="size-4" />
            </a>
        </div>
    @endif
</div>
