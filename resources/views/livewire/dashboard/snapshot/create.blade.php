@php
    $inputClass = 'w-full rounded-xl border border-kb-border bg-kb-surface-2 px-4 py-2.5 text-sm text-kb-text-primary transition-all focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20';
    $labelClass = 'block text-sm font-semibold text-kb-text-secondary';
    $rupiah = fn ($value) => 'Rp' . number_format((float) ($value ?? 0), 0, ',', '.');
@endphp

<div class="mx-auto w-full max-w-4xl space-y-6">

    {{-- Header --}}
    <div class="border-b border-kb-border pb-6">
        <div class="mb-2 inline-flex items-center gap-2 rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
            <flux:icon name="chart-bar" class="size-3.5" />
            Langkah 2 dari 3
        </div>
        <h1 class="font-display text-2xl font-bold tracking-tight text-kb-text-primary sm:text-3xl">Data Penjualan & Tujuan Bisnis</h1>
        <p class="mt-1 text-sm text-kb-text-muted">
            Isi rekap penjualan beberapa bulan terakhir dan pilih tujuan Anda. AI Growth Team akan menganalisis dan
            menyusun 3 rencana aksi prioritas.
        </p>
    </div>

    @unless ($this->hasPassport)
        <div class="flex flex-col gap-4 rounded-2xl border border-amber-200 bg-amber-50 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-3">
                <flux:icon name="exclamation-triangle" class="mt-0.5 size-5 shrink-0 text-amber-600" />
                <div>
                    <p class="text-sm font-semibold text-amber-900">Profil bisnis belum diisi</p>
                    <p class="text-sm text-amber-800">AI membutuhkan profil bisnis Anda sebelum dapat menganalisis data penjualan.</p>
                </div>
            </div>
            <a href="{{ route('passport.index') }}" wire:navigate
                class="btn-gradient-primary inline-flex shrink-0 items-center justify-center rounded-xl px-5 py-2.5 text-sm font-semibold text-white">
                Isi Profil Bisnis
            </a>
        </div>
    @endunless

    <form wire:submit="submit" class="space-y-6">

        {{-- Card 1: period --}}
        <section class="space-y-5 rounded-2xl border border-kb-border bg-white p-6 shadow-sm sm:p-8">
            <div class="flex items-center gap-3 border-b border-kb-border-subtle pb-4">
                <div class="flex size-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <flux:icon name="calendar" class="size-5" />
                </div>
                <div>
                    <h2 class="font-display text-base font-semibold text-kb-text-primary">1. Periode Data Penjualan</h2>
                    <p class="text-xs text-kb-text-muted">Rentang waktu dari angka yang Anda masukkan di bawah.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="period_start" class="{{ $labelClass }}">Tanggal Mulai <span class="text-red-500">*</span></label>
                    <input id="period_start" type="date" wire:model="period_start" class="{{ $inputClass }}" />
                    @error('period_start')
                        <p class="text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-1.5">
                    <label for="period_end" class="{{ $labelClass }}">Tanggal Akhir <span class="text-red-500">*</span></label>
                    <input id="period_end" type="date" wire:model="period_end" class="{{ $inputClass }}" />
                    @error('period_end')
                        <p class="text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        {{-- Card 2: sales metrics --}}
        <section class="space-y-5 rounded-2xl border border-kb-border bg-white p-6 shadow-sm sm:p-8">
            <div class="flex items-center gap-3 border-b border-kb-border-subtle pb-4">
                <div class="flex size-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <flux:icon name="arrow-trending-up" class="size-5" />
                </div>
                <div>
                    <h2 class="font-display text-base font-semibold text-kb-text-primary">2. Angka Penjualan</h2>
                    <p class="text-xs text-kb-text-muted">Total selama periode di atas. Perkiraan juga tidak apa-apa.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                <div class="space-y-1.5">
                    <label for="revenue" class="{{ $labelClass }}">Total Omzet <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-xs font-semibold text-kb-text-faint">Rp</span>
                        <input id="revenue" type="number" inputmode="numeric" min="0" wire:model.live.debounce.500ms="revenue" placeholder="15000000"
                            class="{{ $inputClass }} pl-10" />
                    </div>
                    <p class="text-xs text-kb-text-muted">{{ $rupiah($revenue ?? 0) }}</p>
                    @error('revenue')
                        <p class="text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="total_orders" class="{{ $labelClass }}">Jumlah Pesanan <span class="text-red-500">*</span></label>
                    <input id="total_orders" type="number" inputmode="numeric" min="0" wire:model.live.debounce.500ms="total_orders" placeholder="150"
                        class="{{ $inputClass }}" />
                    <p class="text-xs text-kb-text-muted">Jumlah transaksi/nota.</p>
                    @error('total_orders')
                        <p class="text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="aov" class="{{ $labelClass }}">Rata-rata Nilai Pesanan (AOV)</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-xs font-semibold text-kb-text-faint">Rp</span>
                        <input id="aov" type="number" value="{{ $this->averageOrderValue }}" readonly tabindex="-1"
                            class="w-full cursor-not-allowed rounded-xl border border-kb-border bg-zinc-100 py-2.5 pl-10 pr-4 text-sm font-semibold text-kb-text-muted" />
                    </div>
                    <p class="text-xs text-kb-text-muted">Dihitung otomatis: Omzet ÷ Jumlah Pesanan</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 border-t border-kb-border-subtle pt-5 md:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="new_customers" class="{{ $labelClass }}">Pelanggan Baru <span class="font-normal text-kb-text-faint">(opsional)</span></label>
                    <input id="new_customers" type="number" inputmode="numeric" min="0" wire:model="new_customers" placeholder="0" class="{{ $inputClass }}" />
                    <p class="text-xs text-kb-text-muted">Pembeli yang baru pertama kali belanja.</p>
                </div>
                <div class="space-y-1.5">
                    <label for="returning_customers" class="{{ $labelClass }}">Pelanggan Lama <span class="font-normal text-kb-text-faint">(opsional)</span></label>
                    <input id="returning_customers" type="number" inputmode="numeric" min="0" wire:model="returning_customers" placeholder="0" class="{{ $inputClass }}" />
                    <p class="text-xs text-kb-text-muted">Pembeli yang sudah pernah belanja sebelumnya (repeat order).</p>
                </div>
            </div>
        </section>

        {{-- Card 3: growth goal --}}
        <section class="space-y-5 rounded-2xl border border-kb-border bg-white p-6 shadow-sm sm:p-8">
            <div class="flex items-center gap-3 border-b border-kb-border-subtle pb-4">
                <div class="flex size-10 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                    <flux:icon name="bolt" class="size-5" />
                </div>
                <div>
                    <h2 class="font-display text-base font-semibold text-kb-text-primary">3. Tujuan Bisnis</h2>
                    <p class="text-xs text-kb-text-muted">Apa fokus utama Anda untuk periode berikutnya?</p>
                </div>
            </div>

            <fieldset class="space-y-3">
                <legend class="sr-only">Pilih jenis tujuan</legend>
                @php
                    $goalOptions = [
                        'Increase Sales' => ['Naikkan Omzet', 'Fokus total pendapatan'],
                        'Retention' => ['Tingkatkan Retensi', 'Fokus loyalitas pelanggan'],
                        'AOV' => ['Naikkan AOV', 'Fokus nilai per transaksi'],
                        'Margin' => ['Tingkatkan Margin', 'Fokus keuntungan'],
                    ];
                @endphp
                <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                    @foreach ($goalOptions as $value => [$title, $hint])
                        <label class="group relative flex cursor-pointer select-none flex-col items-center justify-center rounded-2xl border border-kb-border bg-white p-4 text-center transition-all hover:border-blue-300 has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50/50 has-[:checked]:ring-2 has-[:checked]:ring-blue-600/20 has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-blue-500">
                            <input type="radio" wire:model.live="goal_type" value="{{ $value }}" class="sr-only" />
                            <span class="text-sm font-bold text-kb-text-primary group-has-[:checked]:text-blue-700">{{ $title }}</span>
                            <span class="mt-1 text-xs text-kb-text-muted">{{ $hint }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>

            @unless ($this->isTargetInputHidden())
                <div class="animate-fade-in space-y-1.5 pt-2">
                    @if ($this->targetUnit() === 'percent')
                        <label for="target_value" class="{{ $labelClass }}">Target Margin (%)</label>
                        <input id="target_value" type="number" wire:model.live="target_value" placeholder="25" step="0.01" min="0" max="100" class="{{ $inputClass }}" />
                        <p class="text-xs text-kb-text-muted">Persentase keuntungan dari omzet yang ingin dicapai.</p>
                    @else
                        <label for="target_value" class="{{ $labelClass }}">{{ $goal_type === 'AOV' ? 'Target AOV (Rp)' : 'Target Omzet (Rp)' }}</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-xs font-semibold text-kb-text-faint">Rp</span>
                            <input id="target_value" type="number" inputmode="numeric" wire:model.live.debounce.500ms="target_value" placeholder="0" min="0" class="{{ $inputClass }} pl-10" />
                        </div>
                        <p class="text-xs text-kb-text-muted">{{ $rupiah($target_value ?? 0) }}</p>
                    @endif
                    @error('target_value')
                        <p class="text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            @else
                <div class="flex items-center gap-3 rounded-xl border border-blue-100 bg-blue-50/50 p-4">
                    <flux:icon name="information-circle" class="size-5 shrink-0 text-blue-600" />
                    <p class="text-sm leading-relaxed text-blue-900">
                        Retensi pelanggan tidak membutuhkan target angka spesifik — AI akan otomatis fokus menganalisis
                        <em>churn rate</em> dan loyalitas pelanggan Anda.
                    </p>
                </div>
            @endunless
        </section>

        {{-- Actions --}}
        <div class="flex flex-col-reverse items-stretch gap-3 pt-2 sm:flex-row sm:items-center sm:justify-between">
            <p class="flex items-center gap-1.5 text-xs text-kb-text-muted">
                <flux:icon name="clock" class="size-4" />
                Analisis AI biasanya selesai dalam 1–3 menit.
            </p>
            <div class="flex flex-col-reverse gap-3 sm:flex-row">
                <a href="{{ route('dashboard') }}" wire:navigate
                    class="inline-flex items-center justify-center rounded-xl border border-kb-border bg-white px-6 py-3 text-sm font-semibold text-kb-text-secondary transition-colors hover:bg-kb-surface-2">
                    Batal
                </a>
                <button type="submit" @disabled(! $this->hasPassport)
                    class="btn-gradient-primary inline-flex items-center justify-center gap-2 rounded-xl px-8 py-3 text-sm font-semibold text-white shadow-md transition-opacity hover:opacity-95 disabled:cursor-not-allowed disabled:opacity-50"
                    wire:loading.attr="disabled">
                    <flux:icon.loading wire:loading wire:target="submit" class="size-4" />
                    <flux:icon name="sparkles" wire:loading.remove wire:target="submit" class="size-4" />
                    <span wire:loading.remove wire:target="submit">Mulai Analisis AI</span>
                    <span wire:loading wire:target="submit">Mengirim data...</span>
                </button>
            </div>
        </div>
    </form>
</div>
