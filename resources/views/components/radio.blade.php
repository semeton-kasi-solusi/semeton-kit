@props(['label' => null, 'description' => null, 'name' => null, 'value', 'checked' => false, 'id' => null])
@php
    $model = collect($attributes->getAttributes())->first(fn ($v, $k) => str_starts_with($k, 'wire:model'));
    $n = $name ?? $model;
    $key = trim(str_replace(['[', ']'], ['.', ''], (string) $n), '.');
    $isChecked = $model ? $checked : (old($key) !== null ? (string) old($key) === (string) $value : $checked);
    $rid = $id ?? 'sk-'.\Illuminate\Support\Str::slug($key.'-'.$value);
@endphp
<label class="sk-check" for="{{ $rid }}">
    <input type="radio" id="{{ $rid }}" value="{{ $value }}" @if($n && ! $model) name="{{ $n }}" @endif @checked($isChecked)
        {{ $attributes->except(['id', 'name'])->class(['sk-radio']) }}>
    <span>{{ $label ?? $slot }}@if($description)<span class="sk-check-desc">{{ $description }}</span>@endif</span>
</label>
