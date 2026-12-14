<div class="mx-auto flex w-full max-w-5xl flex-1 flex-col gap-6">
    <div>
        <h1 class="font-display text-2xl font-bold text-kb-text-primary">Action Plan</h1>
        <p class="mt-0.5 text-sm text-kb-text-muted">
            Jalankan langkah-langkahnya, lalu klik <strong>Tandai Selesai</strong> dan laporkan hasilnya — AI akan
            belajar dari laporan Anda untuk diagnosis berikutnya.
        </p>
    </div>

    @if (count($groupedPlans) > 0)
        @php $today = now()->format('Y-m-d'); @endphp
        <div class="space-y-10">
            @foreach ($groupedPlans as $groupIndex => $group)
                <section aria-labelledby="group-{{ $group['id'] }}">
                    {{-- Diagnosis header --}}
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="flex size-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-kb-blue-electric to-kb-blue-light text-sm font-bold text-white">
                                {{ $group['number'] }}
                            </div>
                            <div>
                                <h2 id="group-{{ $group['id'] }}" class="font-display text-lg font-semibold text-kb-text-primary">
                                    Diagnosis ke-{{ $group['number'] }}: {{ $group['goal'] }}
                                </h2>
                                <p class="text-xs text-kb-text-muted">
                                    {{ $group['created_at'] }}
                                    @if ($groupIndex === 0)
                                        &middot; <span class="font-semibold text-kb-blue-electric">Terbaru</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('diagnosis.show', $group['id']) }}" wire:navigate
                            class="text-xs font-semibold text-kb-blue-electric hover:underline">
                            Lihat hasil diagnosis &rarr;
                        </a>
                    </div>

                    {{-- Plans in this diagnosis --}}
                    <div class="ml-0 space-y-4 md:ml-11">
                        @foreach ($group['plans'] as $plan)
                            @php $planDone = $plan->checkInFeedbacks->isNotEmpty(); @endphp
                            <article wire:key="plan-{{ $plan['id'] }}" @class([
                                'overflow-hidden rounded-2xl border shadow-sm',
                                'border-emerald-200 bg-emerald-50/30' => $planDone,
                                'border-kb-border bg-kb-surface-1' => ! $planDone,
                            ])>
                                {{-- Plan header --}}
                                <div class="p-4 sm:p-6 sm:pb-4">
                                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                        <div class="flex min-w-0 items-start gap-4">
                                            <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-kb-blue-electric to-kb-blue-light text-lg font-bold text-white"
                                                title="Prioritas {{ $plan['priority_rank'] }}">
                                                {{ $plan['priority_rank'] }}
                                            </div>
                                            <div class="min-w-0">
                                                <h3 class="font-display text-lg font-semibold text-kb-text-primary">{{ $plan['title'] }}</h3>
                                                <p class="mt-1 text-sm text-kb-text-secondary">{{ $plan['description'] }}</p>
                                                <div class="mt-3 flex flex-wrap gap-2">
                                                    <span class="inline-flex items-center gap-1 rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800">
                                                        <flux:icon name="clock" class="size-3.5" />
                                                        {{ $plan['timeline_days'] }} hari
                                                    </span>
                                                    @if (isset($plan['target_kpi']['metric']))
                                                        <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700">
                                                            KPI: {{ $plan['target_kpi']['metric'] }}
                                                        </span>
                                                    @endif
                                                    @if ($planDone)
                                                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800">
                                                            <flux:icon name="check-circle" class="size-3.5" />
                                                            Sudah Ditandai Selesai
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        @unless ($planDone)
                                            <a href="{{ route('check-in.create', $plan['id']) }}" wire:navigate
                                                class="inline-flex shrink-0 items-center gap-1.5 self-start rounded-xl border border-emerald-200 bg-white px-4 py-2 text-sm font-semibold text-emerald-700 shadow-sm transition-colors hover:bg-emerald-50">
                                                <flux:icon name="check-circle" class="size-4" />
                                                Tandai Selesai
                                            </a>
                                        @endunless
                                    </div>
                                </div>

                                {{-- Steps timeline; the latest diagnosis is expanded by default --}}
                                @if (! empty($plan['steps']) && count($plan['steps']) > 0)
                                    <div class="px-4 pb-5 sm:px-6" x-data="{ open: {{ $groupIndex === 0 && ! $planDone ? 'true' : 'false' }} }">
                                        <div class="border-t border-kb-border-subtle pt-4">
                                            <button type="button"
                                                class="group flex w-full items-center justify-between gap-2 rounded-lg py-1 text-left"
                                                x-on:click="open = !open" x-bind:aria-expanded="open">
                                                <span class="text-xs font-semibold uppercase tracking-wider text-kb-text-muted group-hover:text-kb-text-secondary">
                                                    Lihat Langkah-langkah ({{ count($plan['steps']) }})
                                                </span>
                                                <svg class="size-4 text-kb-text-faint transition-transform duration-200"
                                                    x-bind:class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </button>

                                            <div x-show="open" x-collapse x-cloak class="mt-4">
                                                <ol class="relative space-y-4">
                                                    <div class="absolute bottom-0 left-[15px] top-0 w-px bg-kb-border-subtle" aria-hidden="true"></div>

                                                    @foreach ($plan['steps'] as $stepIndex => $step)
                                                        @php
                                                            $date = $step['date'] ?? null;
                                                            $state = match (true) {
                                                                $planDone => 'done',
                                                                $date === $today => 'today',
                                                                $date !== null && $date < $today => 'overdue',
                                                                default => 'pending',
                                                            };
                                                        @endphp
                                                        <li class="relative flex items-start gap-4" wire:key="step-{{ $plan['id'] }}-{{ $stepIndex }}">
                                                            <div @class([
                                                                'relative z-10 flex size-[30px] shrink-0 items-center justify-center rounded-full border-2 text-xs font-bold',
                                                                'border-emerald-500 bg-emerald-500 text-white' => $state === 'done',
                                                                'border-kb-blue-electric bg-kb-blue-electric text-white shadow-lg shadow-kb-blue-electric/30' => $state === 'today',
                                                                'border-amber-300 bg-amber-50 text-amber-700' => $state === 'overdue',
                                                                'border-kb-border bg-kb-surface-2 text-kb-text-muted' => $state === 'pending',
                                                            ])>
                                                                @if ($state === 'done')
                                                                    <flux:icon name="check" class="size-3.5" />
                                                                @else
                                                                    {{ $stepIndex + 1 }}
                                                                @endif
                                                            </div>

                                                            <div class="flex-1 pb-1">
                                                                <div class="mb-1 flex flex-wrap items-center gap-2">
                                                                    <span class="font-display text-sm font-semibold text-kb-text-primary">{{ $step['title'] }}</span>
                                                                    @if ($state === 'today')
                                                                        <span class="rounded bg-blue-100 px-2 py-0.5 text-[11px] font-medium text-blue-800">Hari Ini</span>
                                                                    @elseif ($state === 'overdue')
                                                                        <span class="rounded bg-amber-100 px-2 py-0.5 text-[11px] font-medium text-amber-800">Terlewat</span>
                                                                    @endif
                                                                </div>
                                                                <p class="text-sm leading-relaxed text-kb-text-secondary">{{ $step['description'] }}</p>
                                                                @if ($date)
                                                                    <div class="mt-1.5 flex items-center gap-1.5 text-xs text-kb-text-muted">
                                                                        <flux:icon name="calendar" class="size-3.5" />
                                                                        {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d M Y') }}
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </li>
                                                    @endforeach
                                                </ol>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    @else
        <div class="rounded-2xl border border-kb-border bg-kb-surface-1 p-12 text-center shadow-sm">
            <div class="mx-auto mb-4 flex size-16 items-center justify-center rounded-2xl border border-kb-blue-electric/15 bg-kb-blue-electric/10">
                <flux:icon name="clipboard-document-list" class="size-8 text-kb-blue-electric/50" />
            </div>
            <h2 class="mb-2 font-display text-xl font-semibold text-kb-text-primary">Belum ada Action Plan</h2>
            <p class="mb-6 text-sm text-kb-text-muted">
                Jalankan diagnosis terlebih dahulu. AI akan menyusun 3 rencana aksi prioritas lengkap dengan jadwal harian.
            </p>
            <a href="{{ route('snapshot.create') }}" wire:navigate
                class="btn-gradient-primary inline-flex items-center rounded-xl px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-opacity hover:opacity-90">
                Mulai Diagnosis
            </a>
        </div>
    @endif
</div>
