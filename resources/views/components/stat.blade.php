{{--
  Card statistik (KPI).
  <x-sk::stat label="Pegawai aktif" value="248" icon="users" delta="12%" trend="up" hint="dari bulan lalu" />
  inverse: naik = buruk (mis. keluhan, biaya). href: seluruh card menjadi link.
--}}
@props(['label', 'value' => null, 'icon' => null, 'variant' => 'primary', 'delta' => null, 'trend' => null, 'inverse' => false, 'hint' => null, 'href' => null])
@php
    $tone = match ($trend) {
        'up' => $inverse ? 'is-bad' : 'is-good',
        'down' => $inverse ? 'is-good' : 'is-bad',
        default => null,
    };
@endphp
<div {{ $attributes->class(['sk-card sk-stat', 'is-link' => $href]) }}>
    <div class="sk-stat-top">
        <div class="sk-stat-label">@if ($href)<a href="{{ $href }}" class="sk-card-link">{{ $label }}</a>@else{{ $label }}@endif</div>
        @if ($icon)<span class="sk-card-icon is-{{ $variant }}"><x-sk::icon :name="$icon" /></span>@endif
    </div>
    <div class="sk-stat-value">{{ $value ?? $slot }}</div>
    @if ($delta !== null || $hint)
        <div class="sk-stat-meta">
            @if ($delta !== null)
                <span @class(['sk-stat-delta', $tone => $tone])>
                    @if ($tone)<x-sk::icon :name="'trending-'.$trend" /><span class="sr-only">{{ $trend === 'up' ? 'Naik' : 'Turun' }}</span>@endif
                    {{ $delta }}
                </span>
            @endif
            @if ($hint)<span>{{ $hint }}</span>@endif
        </div>
    @endif
</div>
