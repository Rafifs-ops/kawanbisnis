<div class="mx-auto w-full max-w-4xl" x-data="{ showAddProductModal: @entangle('showAddProductModal') }">

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-gray-100 pb-6">
        <div>
            <div
                class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold mb-2">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Langkah 1 dari 3
            </div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">Profil Bisnis Anda</h1>
            <p class="text-sm text-gray-500 mt-1">Lengkapi informasi ini agar AI Agent dapat memberikan
                analisis dan strategi yang paling akurat.</p>
        </div>
    </div>

    <!-- Modal: Sukses Pertama Kali -->
    @if ($justSavedFirstTime)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm animate-fade-in"
            x-transition>
            <div
                class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl border border-gray-100 p-8 text-center space-y-5">
                <button type="button" wire:click="dismissFirstSaveModal" aria-label="Tutup"
                    class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition-colors p-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div
                    class="mx-auto w-16 h-16 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center shadow-inner">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>

                <div class="space-y-2">
                    <h2 class="font-display text-xl font-bold text-gray-900">Profil Bisnis Berhasil Disimpan!</h2>
                    <p class="text-sm text-gray-500 leading-relaxed">Hebat! Fondasi bisnismu sudah siap. Langkah
                        berikutnya, mari masukkan data penjualan pertamamu.</p>
                </div>

                <div class="space-y-2.5 pt-2">
                    <a href="{{ route('snapshot.create') }}" wire:navigate class="block w-full">
                        <button type="button"
                            class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl px-5 py-3 text-sm font-semibold shadow-md shadow-blue-500/20 inline-flex items-center justify-center gap-2 transition-all">
                            <span>Lanjut Isi Data Penjualan</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </a>

                    <button type="button" wire:click="dismissFirstSaveModal"
                        class="w-full py-2.5 text-xs font-medium text-gray-400 hover:text-gray-700 transition-colors">
                        Nanti saja, kembali ke dashboard
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal: Data Diupdate -->
    @if ($showUpdateSavedModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm animate-fade-in"
            x-transition>
            <div
                class="relative w-full max-w-sm bg-white rounded-3xl shadow-2xl border border-gray-100 p-6 text-center space-y-4">
                <div
                    class="mx-auto w-12 h-12 rounded-full bg-emerald-50 border border-emerald-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <div class="space-y-1">
                    <h2 class="font-display text-lg font-bold text-gray-900">Perubahan Disimpan</h2>
                    <p class="text-xs text-gray-500">Data profil bisnis Anda telah berhasil diperbarui.</p>
                </div>
                <button type="button" wire:click="dismissFirstSaveModal"
                    class="w-full bg-gray-900 hover:bg-gray-800 text-white rounded-xl py-2.5 text-xs font-medium transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    @endif

    <!-- Form Utama -->
    <form wire:submit="save" class="space-y-6">

        <!-- Kartu 1: Informasi Dasar -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="flex items-center gap-3 border-b border-gray-100 pb-4">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-display text-base font-semibold text-gray-900">Identitas Bisnis</h2>
                    <p class="text-xs text-gray-500">Nama dan kategori bidang usaha Anda.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="space-y-1.5">
                    <label for="field-business_name" class="block text-xs font-semibold uppercase tracking-wider text-gray-600">Nama Bisnis <span
                            class="text-red-500">*</span></label>
                    <input id="field-business_name" type="text" wire:model="business_name" placeholder="Contoh: Warung Teh Manis"
                        class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                    @error('business_name')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="field-business_type" class="block text-xs font-semibold uppercase tracking-wider text-gray-600">Jenis Bisnis <span
                            class="text-red-500">*</span></label>
                    <select id="field-business_type" wire:model="business_type"
                        class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                        <option value="F&B">F&B (Makanan & Minuman)</option>
                        <option value="Fashion">Fashion & Pakaian</option>
                        <option value="Retail">Retail / Toko Kelontong</option>
                        <option value="Service">Service / Jasa / Layanan</option>
                    </select>
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="field-target_customer" class="block text-xs font-semibold uppercase tracking-wider text-gray-600">Target
                    Pelanggan</label>
                <input id="field-target_customer" type="text" wire:model="target_customer"
                    placeholder="Contoh: Mahasiswa & Pekerja Kantoran 18-30 tahun"
                    class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                <span class="text-[11px] text-gray-400">Siapa target utama pembeli produk Anda?</span>
            </div>

            <div class="space-y-1.5">
                <label for="field-business_description" class="block text-xs font-semibold uppercase tracking-wider text-gray-600">Deskripsi Singkat
                    Bisnis</label>
                <textarea id="field-business_description" wire:model="business_description" rows="3"
                    placeholder="Ceritakan singkat apa yang membuat produk Anda unik..."
                    class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all resize-y"></textarea>
            </div>
        </div>

        <!-- Kartu 2: Produk Utama -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 pb-4">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="font-display text-base font-semibold text-gray-900">Produk Unggulan</h2>
                        <p class="text-xs text-gray-500">Daftar produk yang paling diandalkan.</p>
                    </div>
                </div>
                <button type="button" wire:click="$set('showAddProductModal', true)"
                    class="inline-flex items-center justify-center gap-1.5 px-4 py-2 text-xs font-semibold text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-xl transition-colors border border-blue-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Produk Baru</span>
                </button>
            </div>

            @if (count($products) > 0)
                <div class="overflow-x-auto border border-gray-100 rounded-2xl">
                    <table class="w-full text-left text-sm">
                        <thead
                            class="bg-gray-50/75 border-b border-gray-100 text-xs font-bold text-gray-400 uppercase tracking-wider">
                            <tr>
                                <th class="px-5 py-3.5">Nama Produk</th>
                                <th class="px-5 py-3.5">Harga Jual</th>
                                <th class="px-5 py-3.5">Estimasi Margin</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @foreach ($products as $index => $product)
                                <tr class="hover:bg-blue-50/20 transition-colors">
                                    <td class="px-5 py-3.5 font-medium text-gray-900">{{ $product['name'] }}</td>
                                    <td class="px-5 py-3.5 text-gray-600 font-semibold">
                                        Rp{{ number_format($product['price'], 0, ',', '.') }}</td>
                                    <td class="px-5 py-3.5">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">
                                            {{ $product['margin'] }}%
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <button type="button" wire:click="removeProduct({{ $index }})"
                                            wire:loading.attr="disabled"
                                            wire:target="removeProduct({{ $index }})"
                                            class="inline-flex items-center gap-1 px-3 py-1 text-xs font-medium text-red-600 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors disabled:opacity-50">
                                            <span wire:loading.remove
                                                wire:target="removeProduct({{ $index }})">Hapus</span>
                                            <span wire:loading
                                                wire:target="removeProduct({{ $index }})">Menghapus...</span>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div
                    class="text-center py-8 px-4 rounded-2xl border-2 border-dashed border-gray-100 bg-gray-50/50 space-y-2">
                    <p class="text-sm font-medium text-gray-600">Belum ada produk yang ditambahkan.</p>
                    <p class="text-xs text-gray-400">Klik tombol "Tambah Produk Baru" di atas untuk memasukkan produk
                        pertama Anda.</p>
                </div>
            @endif
        </div>

        <!-- Kartu 3: Saluran Penjualan -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="flex items-center gap-3 border-b border-gray-100 pb-4">
                <div
                    class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-display text-base font-semibold text-gray-900">Saluran Penjualan (Sales Channels)
                    </h2>
                    <p class="text-xs text-gray-500">Di mana saja pelanggan bisa membeli produk Anda?</p>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
                @foreach (['Store', 'Instagram', 'Tokopedia', 'Shopee', 'WhatsApp'] as $channel)
                    <label
                        class="relative flex items-center gap-3 p-3.5 rounded-xl border border-gray-200 hover:border-blue-400 hover:bg-blue-50/20 cursor-pointer transition-all select-none">
                        <input type="checkbox" value="{{ $channel }}" wire:model="sales_channels"
                            class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500" />
                        <span class="text-xs font-semibold text-gray-700">{{ $channel }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Kartu 4: Anggaran & Sumber Daya -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="flex items-center gap-3 border-b border-gray-100 pb-4">
                <div
                    class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-display text-base font-semibold text-gray-900">Kapasitas & Anggaran</h2>
                    <p class="text-xs text-gray-500">Membantu AI memberikan saran strategi yang masuk akal dengan
                        sumber daya Anda.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="space-y-1.5">
                    <label for="field-marketing_budget" class="block text-xs font-semibold uppercase tracking-wider text-gray-600">Budget Marketing
                        / Bulan (Rp)</label>
                    <div class="relative">
                        <span
                            class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs text-gray-400 font-semibold">Rp</span>
                        <input id="field-marketing_budget" type="number" wire:model="marketing_budget" placeholder="0"
                            class="w-full pl-10 pr-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                    </div>
                </div>
                <div class="space-y-1.5">
                    <label for="field-team_capacity" class="block text-xs font-semibold uppercase tracking-wider text-gray-600">Kapasitas Tim
                        (Jumlah Orang)</label>
                    <div class="relative">
                        <input id="field-team_capacity" type="number" wire:model="team_capacity" placeholder="1"
                            class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                        <span
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-xs text-gray-400">Orang</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Aksi Simpan Bawah -->
        <div class="flex items-center justify-end pt-2">
            <button type="submit" wire:loading.attr="disabled" wire:target="save"
                class="w-full sm:w-auto bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white inline-flex items-center justify-center gap-2 rounded-xl px-8 py-3 text-sm font-semibold shadow-md shadow-blue-500/20 hover:opacity-95 transition-all disabled:opacity-60">
                <svg wire:loading wire:target="save" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white"
                    fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
                <span wire:loading.remove wire:target="save">Simpan Perubahan Profil</span>
                <span wire:loading wire:target="save">Menyimpan Profil...</span>
            </button>
        </div>
    </form>

    <!-- Modal: Tambah Produk -->
    <div x-show="showAddProductModal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
        x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" style="display: none;">

        <div @click.away="showAddProductModal = false"
            class="w-full max-w-md bg-white rounded-3xl shadow-2xl border border-gray-100 p-6 sm:p-8 space-y-6"
            x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">

            <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                <h3 class="font-display text-lg font-bold text-gray-900">Tambah Produk Baru</h3>
                <button type="button" wire:click="$set('showAddProductModal', false)"
                    class="text-gray-400 hover:text-gray-600 p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="space-y-4">
                <div class="space-y-1.5">
                    <label for="field-new_product_name" class="block text-xs font-semibold uppercase tracking-wider text-gray-600">Nama
                        Produk</label>
                    <input id="field-new_product_name" type="text" wire:model="new_product_name" placeholder="Contoh: Es Teh Jumbo"
                        class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="field-new_product_price" class="block text-xs font-semibold uppercase tracking-wider text-gray-600">Harga Jual
                            (Rp)</label>
                        <input id="field-new_product_price" type="number" wire:model="new_product_price" placeholder="5000"
                            class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                    </div>
                    <div class="space-y-1.5">
                        <label for="field-new_product_margin" class="block text-xs font-semibold uppercase tracking-wider text-gray-600">Margin
                            (%)</label>
                        <input id="field-new_product_margin" type="number" wire:model="new_product_margin" placeholder="40"
                            class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" wire:click="$set('showAddProductModal', false)"
                        class="px-5 py-2.5 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">
                        Batal
                    </button>
                    <button type="button" wire:click="addProduct" wire:loading.attr="disabled"
                        wire:target="addProduct"
                        class="bg-blue-600 hover:bg-blue-700 inline-flex items-center gap-2 px-5 py-2.5 text-xs font-semibold text-white rounded-xl shadow-md shadow-blue-500/20 transition-all disabled:opacity-60">
                        <span wire:loading.remove wire:target="addProduct">Tambah Produk</span>
                        <span wire:loading wire:target="addProduct">Menambahkan...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
