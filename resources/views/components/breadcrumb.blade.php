{{-- <x-sk::breadcrumb :items="[['label' => 'Pegawai', 'href' => route('employees.index')], ['label' => 'Detail']]" /> --}}
@props(['items' => [], 'home' => null])
@php
    $list = collect($items)->map(fn ($i, $k) => is_array($i) ? $i : (is_string($k) ? ['label' => $k, 'href' => $i] : ['label' => $i]))->values();
    if ($home) $list->prepend(['label' => 'Beranda', 'href' => $home, 'icon' => 'home']);
@endphp
<nav {{ $attributes->class(['sk-breadcrumb']) }} aria-label="Breadcrumb">
    @foreach ($list as $i => $item)
        @if ($i > 0)<x-sk::icon name="chevron-right" />@endif
        @if (! $loop->last && ! empty($item['href']))
            <a href="{{ $item['href'] }}" style="display:inline-flex;align-items:center;gap:.25rem">@if(!empty($item['icon']))<x-sk::icon :name="$item['icon']" style="width:.875rem;height:.875rem;opacity:1" />@endif{{ $item['label'] }}</a>
        @else
            <span @if($loop->last) aria-current="page" @endif>{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
