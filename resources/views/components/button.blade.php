@props([
    'variant' => 'primary', // 'primary', 'secondary', 'danger', 'dark'
    'size'    => 'md',      // 'sm', 'md', 'lg'
    'type'    => 'button',
    'tag'     => 'button',  // 'button' atau 'a'
])

@php
    // Variabel warna disesuaikan dengan tailwind.config.js
    $variantClasses = [
        'primary'   => 'bg-primary hover:bg-yellow-400 text-secondary',
        'secondary' => 'bg-white hover:bg-neutral-custom text-secondary',
        'danger'    => 'bg-red-500 hover:bg-red-600 text-white',
        'dark'      => 'bg-secondary hover:bg-slate-800 text-white',
    ][$variant] ?? 'bg-primary hover:bg-yellow-400 text-secondary';

    // Ukuran tombol
    $sizeClasses = [
        'sm' => 'px-3 py-1.5 text-xs rounded-full',
        'md' => 'px-4 py-2.5 text-sm rounded-full',
        'lg' => 'px-6 py-3.5 text-base rounded-full',
    ][$size] ?? 'px-4 py-2.5 text-sm rounded-full';

    $classes = "wr-smooth-button font-headline font-bold border-0 inline-flex items-center justify-center gap-2 {$variantClasses} {$sizeClasses}";
@endphp

@if ($tag === 'a')
    <a {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
