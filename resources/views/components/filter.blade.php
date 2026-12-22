{{--
  Tombol filter "Label: Nilai ▾".
  Form GET : <x-sk::filter label="Status" name="status" :options="[...]" submit />
  Livewire : <x-sk::filter label="Status" wire:model.live="filter.status" :options="[...]" />
--}}
@props(['label', 'name' => null, 'options' => [], 'value' => null, 'allLabel' => 'Semua', 'submit' => false, 'align' => 'start'])
@php
    $model = collect($attributes->getAttributes())->first(fn ($v, $k) => str_starts_with($k, 'wire:model'));
    $key = trim(str_replace(['[', ']'], ['.', ''], (string) ($name ?? $model)), '.');
    $input = $model ? null : request()->input($key);
    $current = $model ? ($value ?? '') : (string) (is_scalar($input) ? $input : ($value ?? ''));
    $opts = collect($options)->map(fn ($l, $v) => is_array($l) ? $l : ['value' => (string) $v, 'label' => $l])->values()->all();
@endphp
<div class="sk-dropdown" x-data="skFilter(@js(['value' => $current, 'options' => $opts, 'allLabel' => $allLabel, 'submit' => $submit, 'align' => $align]))" x-on:keydown="open && onKey($event)">
    <input type="hidden" x-ref="input" value="{{ $current }}" @if($name && ! $model) name="{{ $name }}" @endif {{ $attributes->whereStartsWith('wire:model') }}>
    <button type="button" x-ref="trigger" x-on:click="toggle()" {{ $attributes->whereDoesntStartWith('wire:model')->class(['sk-btn sk-filter-btn']) }} :class="value !== '' && 'is-set'" :aria-expanded="open">
        <span>{{ $label }}:</span> <strong x-text="label">{{ collect($opts)->firstWhere('value', $current)['label'] ?? $allLabel }}</strong>
        <x-sk::icon name="chevron-down" class="sk-chev" />
    </button>
    <template x-teleport="body">
        <div class="sk-menu" x-ref="menu" x-show="open" x-cloak role="menu" x-on:keydown="onKey($event)"
            x-on:click.outside="if (! $refs.trigger.contains($event.target)) close()">
            <button type="button" class="sk-menu-item" :class="value === '' && 'is-selected'" x-on:click="pick(''); close(true)">{{ $allLabel }}
                <x-sk::icon name="check" class="sk-menu-check" x-show="value === ''" /></button>
            <div class="sk-menu-sep"></div>
            <template x-for="o in options" :key="o.value">
                <button type="button" class="sk-menu-item" :class="String(value) === String(o.value) && 'is-selected'" x-on:click="pick(o.value); close(true)">
                    <span x-text="o.label"></span><x-sk::icon name="check" class="sk-menu-check" x-show="String(value) === String(o.value)" />
                </button>
            </template>
        </div>
    </template>
</div>
