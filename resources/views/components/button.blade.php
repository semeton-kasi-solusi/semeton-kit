@props([
    'variant' => null,   // primary | secondary | danger | success | warning | info | soft | ghost | link
    'size' => null,      // sm | lg
    'icon' => null,      // nama ikon di depan
    'iconEnd' => null,
    'href' => null,
    'type' => 'button',
    'loading' => false,
    'block' => false,
    'square' => false,   // tombol ikon saja (wajib beri aria-label)
])
@php
    $classes = collect([
        'sk-btn',
        $variant ? "sk-btn-{$variant}" : null,
        $size ? "sk-btn-{$size}" : null,
        $square ? 'sk-btn-icon' : null,
        $block ? 'sk-btn-block' : null,
        $loading ? 'is-loading' : null,
    ])->filter()->implode(' ');
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
        @if ($icon)<x-sk::icon :name="$icon" />@endif{{ $slot }}@if ($iconEnd)<x-sk::icon :name="$iconEnd" />@endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }} @if($loading) disabled aria-busy="true" @endif>
        @if ($icon)<x-sk::icon :name="$icon" />@endif{{ $slot }}@if ($iconEnd)<x-sk::icon :name="$iconEnd" />@endif
    </button>
@endif
