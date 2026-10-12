<div class="max-w-4xl mx-auto px-4 py-8">

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-gray-100 pb-6">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold mb-2">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                Langkah Kedua Setup
            </div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">Upload Data Penjualan & Target</h1>
            <p class="text-sm text-gray-500 mt-1">Masukkan data penjualan beberapa bulan terakhir dan tentukan tujuan bisnis agar AI dapat merumuskan strategi.</p>
        </div>
    </div>

    <!-- Form Utama -->
    <form wire:submit="submit" class="space-y-6">

        <!-- Kartu 1: Periode Data -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="flex items-center gap-3 border-b border-gray-100 pb-4">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-display text-base font-semibold text-gray-900">Periode Data Penjualan</h2>
                    <p class="text-xs text-gray-500">Rentang waktu rekapitulasi data yang Anda masukkan.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600">Tanggal Mulai <span class="text-red-500">*</span></label>
                    <input type="date" wire:model="period_start"
                        class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-gray-800" />
                    @error('period_start')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600">Tanggal Akhir <span class="text-red-500">*</span></label>
                    <input type="date" wire:model="period_end"
                        class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-gray-800" />
                    @error('period_end')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Kartu 2: Metrik Penjualan -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="flex items-center gap-3 border-b border-gray-100 pb-4">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-display text-base font-semibold text-gray-900">Metrik Kinerja Penjualan</h2>
                    <p class="text-xs text-gray-500">Angka omzet dan jumlah transaksi selama periode tersebut.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600">Total Revenue (Omzet)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs text-gray-400 font-semibold">Rp</span>
                        <input type="number" wire:model.live.debounce.500ms="revenue" placeholder="0"
                            class="w-full pl-10 pr-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                    </div>
                    @error('revenue')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600">Total Pesanan</label>
                    <input type="number" wire:model.live.debounce.500ms="total_orders" placeholder="0"
                        class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                    @error('total_orders')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600">Rata-rata Nilai Pesanan (AOV)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs text-gray-400 font-semibold">Rp</span>
                        <input type="number" value="{{ $this->averageOrderValue }}" readonly
                            class="w-full pl-10 pr-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-100/70 text-gray-500 cursor-not-allowed font-semibold" />
                    </div>
                    <p class="text-[11px] text-gray-400">Dihitung otomatis: Revenue / Total Pesanan</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2 border-t border-gray-50">
                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600">Pelanggan Baru</label>
                    <input type="number" wire:model="new_customers" placeholder="0"
                        class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                </div>
                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600">Pelanggan Lama (Returning)</label>
                    <input type="number" wire:model="returning_customers" placeholder="0"
                        class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                </div>
            </div>
        </div>

        <!-- Kartu 3: Target Pertumbuhan -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="flex items-center gap-3 border-b border-gray-100 pb-4">
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-display text-base font-semibold text-gray-900">Target Pertumbuhan Bisnis</h2>
                    <p class="text-xs text-gray-500">Pilih fokus utama yang ingin dicapai pada periode berikutnya.</p>
                </div>
            </div>

            <div class="space-y-3">
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600">Pilih Jenis Target</label>

                <!-- Grid Pilihan Target dengan Desain Kartu Radio yang Menarik -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    <label class="relative flex flex-col items-center justify-center p-4 rounded-2xl border border-gray-200 bg-white shadow-xs cursor-pointer hover:border-blue-300 hover:bg-blue-50/10 transition-all select-none group has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50/30 has-[:checked]:ring-2 has-[:checked]:ring-blue-600/20">
                        <input type="radio" wire:model.live="goal_type" value="Increase Sales" class="sr-only" />
                        <span class="text-xs font-bold text-gray-800 group-has-[:checked]:text-blue-700">Naikkan Omzet</span>
                        <span class="text-[10px] text-gray-400 mt-1 text-center">Fokus total pendapatan</span>
                    </label>

                    <label class="relative flex flex-col items-center justify-center p-4 rounded-2xl border border-gray-200 bg-white shadow-xs cursor-pointer hover:border-blue-300 hover:bg-blue-50/10 transition-all select-none group has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50/30 has-[:checked]:ring-2 has-[:checked]:ring-blue-600/20">
                        <input type="radio" wire:model.live="goal_type" value="Retention" class="sr-only" />
                        <span class="text-xs font-bold text-gray-800 group-has-[:checked]:text-blue-700">Tingkatkan Retensi</span>
                        <span class="text-[10px] text-gray-400 mt-1 text-center">Fokus loyalitas pelanggan</span>
                    </label>

                    <label class="relative flex flex-col items-center justify-center p-4 rounded-2xl border border-gray-200 bg-white shadow-xs cursor-pointer hover:border-blue-300 hover:bg-blue-50/10 transition-all select-none group has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50/30 has-[:checked]:ring-2 has-[:checked]:ring-blue-600/20">
                        <input type="radio" wire:model.live="goal_type" value="AOV" class="sr-only" />
                        <span class="text-xs font-bold text-gray-800 group-has-[:checked]:text-blue-700">Naikkan AOV</span>
                        <span class="text-[10px] text-gray-400 mt-1 text-center">Fokus ukuran keranjang</span>
                    </label>

                    <label class="relative flex flex-col items-center justify-center p-4 rounded-2xl border border-gray-200 bg-white shadow-xs cursor-pointer hover:border-blue-300 hover:bg-blue-50/10 transition-all select-none group has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50/30 has-[:checked]:ring-2 has-[:checked]:ring-blue-600/20">
                        <input type="radio" wire:model.live="goal_type" value="Margin" class="sr-only" />
                        <span class="text-xs font-bold text-gray-800 group-has-[:checked]:text-blue-700">Tingkatkan Margin</span>
                        <span class="text-[10px] text-gray-400 mt-1 text-center">Fokus profitabilitas</span>
                    </label>
                </div>
            </div>

            <!-- Input Dinamis Target -->
            @unless ($this->isTargetInputHidden())
                <div class="space-y-1.5 pt-2 animate-fade-in">
                    @if ($this->targetUnit() === 'percent')
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600">Target Margin (%)</label>
                        <input type="number" wire:model.live="target_value" placeholder="25" step="0.01" min="0" max="100"
                            class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                    @elseif ($goal_type === 'AOV')
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600">Target AOV (Rp)</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs text-gray-400 font-semibold">Rp</span>
                            <input type="number" wire:model.live="target_value" placeholder="0" min="0"
                                class="w-full pl-10 pr-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                        </div>
                    @else
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600">Target Omzet (Rp)</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs text-gray-400 font-semibold">Rp</span>
                            <input type="number" wire:model.live="target_value" placeholder="0" min="0"
                                class="w-full pl-10 pr-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                        </div>
                    @endif
                    @error('target_value')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            @else
                <div class="p-4 rounded-xl bg-blue-50/50 border border-blue-100 flex items-center gap-3">
                    <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-xs text-blue-900 leading-relaxed">
                        Retensi pelanggan tidak membutuhkan target angka spesifik — AI akan otomatis fokus menganalisis *churn rate* dan loyalitas pelanggan Anda.
                    </p>
                </div>
            @endunless
        </div>

        <!-- Tombol Aksi Bawah -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('dashboard') }}">
                <button type="button"
                    class="px-6 py-3 rounded-xl border border-gray-200 bg-white text-xs font-semibold text-gray-700 shadow-xs hover:bg-gray-50 transition-colors">
                    Batal
                </button>
            </a>
            <button type="submit"
                class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 inline-flex items-center gap-2 px-8 py-3 rounded-xl text-xs font-semibold text-white shadow-md shadow-blue-500/20 hover:opacity-95 disabled:opacity-50 transition-all"
                wire:loading.attr="disabled">
                <svg wire:loading wire:target="submit" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span wire:loading.remove wire:target="submit">Mulai Analisis AI Sekarang</span>
                <span wire:loading wire:target="submit">Sedang Memproses Data...</span>
            </button>
        </div>
    </form>
</div>
