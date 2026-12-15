@props([
    'label',
    'open' => false,
])

{{-- Keeps the manual email form out of sight until requested; native <details> works without JavaScript. --}}
<details {{ $attributes->merge(['class' => 'group', 'data-test' => 'email-disclosure', 'open' => $open]) }}>
    <summary class="flex cursor-pointer list-none items-center justify-center gap-1.5 rounded-lg py-1 text-sm text-kb-text-muted transition-colors hover:text-kb-text-primary focus-visible:outline-2 focus-visible:outline-kb-blue-electric [&::-webkit-details-marker]:hidden">
        {{ $label }}
        <flux:icon name="chevron-down" variant="micro" class="transition-transform group-open:rotate-180" />
    </summary>

    <div class="pt-6">
        {{ $slot }}
    </div>
</details>
