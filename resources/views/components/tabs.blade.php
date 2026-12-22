{{--
  Tabs sisi klien:
    <x-sk::tabs :tabs="['profil' => 'Profil', 'dokumen' => ['label' => 'Dokumen', 'icon' => 'file', 'badge' => 3]]" hash>
        <x-sk::tab-panel name="profil">...</x-sk::tab-panel>
        <x-sk::tab-panel name="dokumen">...</x-sk::tab-panel>
    </x-sk::tabs>
  Tabs berupa link (halaman terpisah):
    <x-sk::tabs :links="[['label' => 'Profil', 'href' => route('x.profile'), 'match' => 'x.profile']]" />
  variant: underline (default) | pills
--}}
@props(['tabs' => [], 'links' => [], 'active' => null, 'variant' => 'underline', 'hash' => false, 'label' => 'Tab'])
@php
    $norm = fn ($t, $k) => is_array($t) ? $t + ['name' => $k] : ['name' => $k, 'label' => $t];
    $items = collect($tabs)->map($norm)->values();
    $uid = 'sk-tabs-'.substr(md5(json_encode($items->pluck('name')).$label), 0, 6);
@endphp
<div {{ $attributes->class(['sk-tabs', 'sk-tabs-pills' => $variant === 'pills']) }}
    @if($items->isNotEmpty()) x-data="skTabs({ active: @js($active ?? $items->first()['name']), hash: {{ $hash ? 'true' : 'false' }} })" @endif>
    @if (count($links))
        <nav class="sk-tabs-list" aria-label="{{ $label }}">
            @foreach ($links as $l)
                @php $on = $l['active'] ?? (isset($l['match']) ? request()->routeIs(...(array) $l['match']) : rtrim(url()->current(), '/') === rtrim(url($l['href']), '/')); @endphp
                <a href="{{ $l['href'] }}" @class(['sk-tab', 'is-active' => $on]) @if($on) aria-current="page" @endif {{ isset($l['navigate']) ? 'wire:navigate' : '' }}>
                    @if(!empty($l['icon']))<x-sk::icon :name="$l['icon']" />@endif{{ $l['label'] }}@if(isset($l['badge']))<span class="sk-badge">{{ $l['badge'] }}</span>@endif
                </a>
            @endforeach
        </nav>
        {{ $slot }}
    @else
        <div class="sk-tabs-list" role="tablist" aria-label="{{ $label }}" x-on:keydown="onKey($event)">
            @foreach ($items as $t)
                <button type="button" role="tab" class="sk-tab" data-tab="{{ $t['name'] }}" id="{{ $uid }}-{{ $t['name'] }}" aria-controls="{{ $uid }}-{{ $t['name'] }}-panel"
                    :aria-selected="active === @js($t['name'])" :tabindex="active === @js($t['name']) ? 0 : -1" x-on:click="select(@js($t['name']))" @disabled(!empty($t['disabled']))>
                    @if(!empty($t['icon']))<x-sk::icon :name="$t['icon']" />@endif{{ $t['label'] }}@if(isset($t['badge']))<span class="sk-badge">{{ $t['badge'] }}</span>@endif
                </button>
            @endforeach
        </div>
        <div data-sk-tabs-uid="{{ $uid }}">{{ $slot }}</div>
    @endif
</div>
