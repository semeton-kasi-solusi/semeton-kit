@props([
    'label' => null, 'hint' => null, 'name' => null, 'id' => null, 'error' => null, 'variant' => null,
    'type' => 'text', 'value' => null, 'size' => null, 'required' => false,
    'icon' => null, 'iconEnd' => null, 'prefix' => null, 'suffix' => null,
])
@php
    $f = \Semeton\Kit\Support\Field::make($attributes, $name, $id, $error, $errors ?? null);
    $val = $type === 'password' || $type === 'file' ? null : $f->value($value);
    $grouped = $icon || $iconEnd || $prefix || $suffix;
@endphp
<x-sk::field :label="$label" :for="$f->id" :hint="$hint" :error="$f->error" :required="$required" :class="$attributes->get('class')" :data-input="$variant">
    @if ($grouped)<div @class(['sk-input-group', 'has-start' => $icon, 'has-end' => $iconEnd])>@endif
        @if ($prefix)<span class="sk-addon is-start">{{ $prefix }}</span>@endif
        @if ($icon)<span class="sk-input-icon is-start"><x-sk::icon :name="$icon" /></span>@endif
        <input type="{{ $type }}" id="{{ $f->id }}"
            @if($f->name && ! $f->wire) name="{{ $f->name }}" @endif
            @if(! is_null($val)) value="{{ $val }}" @endif
            @if($required) required @endif
            @if($f->error) aria-invalid="true" @endif
            @if($f->describedBy($hint)) aria-describedby="{{ $f->describedBy($hint) }}" @endif
            {{ $attributes->except(['class', 'id', 'name'])->class(['sk-input', "sk-input-{$size}" => $size]) }}>
        @if ($iconEnd)<span class="sk-input-icon is-end"><x-sk::icon :name="$iconEnd" /></span>@endif
        @if ($suffix)<span class="sk-addon is-end">{{ $suffix }}</span>@endif
    @if ($grouped)</div>@endif
</x-sk::field>
