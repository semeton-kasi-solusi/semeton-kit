{{--
  Header kolom. Bisa diurutkan:
   - Livewire  : <x-sk::th sort="name" :current="$sort" :dir="$dir" wire:click="sortBy('name')">Nama</x-sk::th>
   - Blade GET : <x-sk::th sort="name" :current="request('sort')" :dir="request('dir')" :href="true">Nama</x-sk::th>
--}}
@props(['sort' => null, 'current' => null, 'dir' => 'asc', 'href' => false, 'align' => null, 'width' => null])
@php
    $active = $sort && $current === $sort;
    $nextDir = $active && $dir === 'asc' ? 'desc' : 'asc';
    $ariaSort = $active ? ($dir === 'desc' ? 'descending' : 'ascending') : ($sort ? 'none' : null);
    $icon = ! $active ? '<path d="m7 15 5 5 5-5"/><path d="m7 9 5-5 5 5"/>' : ($dir === 'desc' ? '<path d="m7 15 5 5 5-5"/>' : '<path d="m7 9 5-5 5 5"/>');
    $url = $href === true ? request()->fullUrlWithQuery(['sort' => $sort, 'dir' => $nextDir, 'page' => null]) : $href;
@endphp
<th @class(["is-{$align}" => $align]) @if($ariaSort) aria-sort="{{ $ariaSort }}" @endif @if($width) style="width: {{ $width }}" @endif>
    @if ($sort)
        @if ($url)
            <a href="{{ $url }}" {{ $attributes->class(['sk-th-sort', 'is-active' => $active]) }}>{{ $slot }}<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icon !!}</svg></a>
        @else
            <button type="button" {{ $attributes->class(['sk-th-sort', 'is-active' => $active]) }}>{{ $slot }}<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icon !!}</svg></button>
        @endif
    @else
        {{ $slot }}
    @endif
</th>
