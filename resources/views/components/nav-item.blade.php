{{--
  Item menu. Aktif otomatis bila URL sama dengan href, atau isi :match dengan pola route.
  <x-sk::nav-item href="/" icon="home" label="Dasbor" match="dashboard" />
  <x-sk::nav-item icon="users" label="Pegawai" badge="12" :match="['employees.*']">
      <x-sk::nav-item :href="route('employees.index')" label="Daftar" match="employees.index" />
  </x-sk::nav-item>
--}}
@props(['href' => null, 'icon' => null, 'label' => null, 'active' => null, 'match' => null, 'badge' => null, 'badgeVariant' => null, 'open' => null])
@php
    $hasChildren = trim($slot) !== '';
    if ($active === null) {
        if ($match) {
            $patterns = (array) $match;
            $active = request()->routeIs(...$patterns) || request()->is(...$patterns);
        } elseif ($href && ! $hasChildren) {
            $active = rtrim(url()->current(), '/') === rtrim(url($href), '/');
        } else {
            $active = false;
        }
    }
@endphp
@if ($hasChildren)
    <details {{ $attributes->only('class') }} @if($open ?? $active) open @endif>
        <summary @class(['sk-nav-item', 'is-active' => $active && ! ($open ?? $active)])>
            @if ($icon)<x-sk::icon :name="$icon" />@endif
            <span class="sk-nav-text">{{ $label }}</span>
            @if (! is_null($badge) && $badge !== '')<span class="sk-badge {{ $badgeVariant ? 'sk-badge-'.$badgeVariant : '' }}">{{ $badge }}</span>@endif
            <x-sk::icon name="chevron-right" class="sk-nav-chev" />
        </summary>
        <div class="sk-nav-sub">{{ $slot }}</div>
    </details>
@else
    <a href="{{ $href ?? '#' }}" {{ $attributes->except('class')->merge(['aria-current' => $active ? 'page' : null]) }} {{ $attributes->only('class')->class(['sk-nav-item', 'is-active' => $active]) }}>
        @if ($icon)<x-sk::icon :name="$icon" />@endif
        <span class="sk-nav-text">{{ $label }}</span>
        @if (! is_null($badge) && $badge !== '')<span class="sk-badge {{ $badgeVariant ? 'sk-badge-'.$badgeVariant : '' }}">{{ $badge }}</span>@endif
    </a>
@endif
