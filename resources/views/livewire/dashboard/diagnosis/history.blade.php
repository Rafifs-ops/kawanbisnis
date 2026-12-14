<div class="mx-auto flex w-full max-w-5xl flex-1 flex-col gap-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold text-kb-text-primary">Riwayat Diagnosis</h1>
            <flux:text class="text-kb-text-muted">Semua diagnosis AI Growth Team, termasuk yang sedang berjalan.</flux:text>
        </div>
        @if ($diagnoses->count() > 0)
            <a href="{{ route('snapshot.create') }}" wire:navigate
                class="btn-gradient-primary inline-flex items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white shadow-md transition-opacity hover:opacity-90">
                <flux:icon name="sparkles" class="size-4" />
                Diagnosis Baru
            </a>
        @endif
    </div>

    @if ($diagnoses->count() > 0)
        <ul class="space-y-3">
            @foreach ($diagnoses as $diagnosis)
                <li>
                    <a href="{{ route('diagnosis.show', $diagnosis) }}" wire:navigate
                        class="card-glow block rounded-2xl border border-kb-border bg-kb-surface-1 p-5 transition-shadow hover:shadow-md">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <div class="mb-1 flex flex-wrap items-center gap-2">
                                    <h2 class="font-display font-semibold text-kb-text-primary">
                                        {{ $diagnosis->growthGoal->goalLabel() }}
                                    </h2>
                                    <x-diagnosis-status-badge :status="$diagnosis->status" />
                                </div>
                                <flux:text class="text-sm text-kb-text-muted">
                                    {{ $diagnosis->created_at->translatedFormat('d M Y, H:i') }}
                                    @if ($diagnosis->status === 'completed')
                                        &middot; {{ $diagnosis->actionPlans->count() }} rencana aksi
                                    @endif
                                </flux:text>
                                @if ($diagnosis->status === 'completed' && ($diagnosis->business_diagnosis || $diagnosis->summary_diagnosis))
                                    <flux:text class="mt-2 block line-clamp-2 text-sm text-kb-text-secondary">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($diagnosis->business_diagnosis ?? $diagnosis->summary_diagnosis), 160) }}
                                    </flux:text>
                                @elseif ($diagnosis->status === 'processing')
                                    <flux:text class="mt-2 block text-sm text-kb-text-muted">
                                        Buka untuk melihat proses analisis agen secara langsung.
                                    </flux:text>
                                @elseif ($diagnosis->status === 'failed')
                                    <flux:text class="mt-2 block text-sm text-red-700">
                                        Analisis gagal. Buka untuk mencoba lagi.
                                    </flux:text>
                                @endif
                            </div>
                            <flux:icon name="chevron-right" class="mt-1 size-5 shrink-0 text-kb-text-faint" />
                        </div>
                    </a>
                </li>
            @endforeach
        </ul>
    @else
        <flux:card class="rounded-2xl border-kb-border bg-kb-surface-1 p-12 text-center">
            <div class="mx-auto mb-4 flex size-16 items-center justify-center rounded-2xl border border-kb-blue-electric/15 bg-kb-blue-electric/10">
                <flux:icon name="clock" class="size-8 text-kb-blue-electric/50" />
            </div>
            <flux:heading level="2" class="mb-2 font-display text-xl font-semibold text-kb-text-primary">Belum ada diagnosis</flux:heading>
            <flux:text class="mb-6 text-kb-text-muted">
                Jalankan diagnosis pertama Anda untuk melihat riwayatnya di sini.
            </flux:text>
            <flux:button :href="route('snapshot.create')" wire:navigate variant="primary" class="btn-gradient-primary rounded-xl">
                Mulai Diagnosis
            </flux:button>
        </flux:card>
    @endif
</div>
