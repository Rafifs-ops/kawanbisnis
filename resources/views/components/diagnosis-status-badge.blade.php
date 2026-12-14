@props(['status'])

@php
    [$label, $classes] = match ($status) {
        'completed' => ['Selesai', 'bg-emerald-50 text-emerald-700 border-emerald-200'],
        'processing' => ['Diproses', 'bg-amber-50 text-amber-700 border-amber-200'],
        'failed' => ['Gagal', 'bg-red-50 text-red-700 border-red-200'],
        default => ['Menunggu', 'bg-zinc-100 text-zinc-600 border-zinc-200'],
    };
@endphp

<span {{ $attributes->class(['inline-flex shrink-0 items-center gap-1 rounded-full border px-2 py-0.5 text-[11px] font-semibold', $classes]) }}>
    @if ($status === 'processing')
        <span class="live-dot size-1.5 rounded-full bg-amber-500" aria-hidden="true"></span>
    @endif
    {{ $label }}
</span>
