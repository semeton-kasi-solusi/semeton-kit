@props([
    'label' => null, 'hint' => null, 'name' => null, 'id' => null, 'error' => null, 'variant' => null, 'required' => false,
    'value' => null, 'placeholder' => 'Pilih tanggal',
    'mode' => 'single',   // single | range | multiple
    'time' => false, 'timeOnly' => false,
    'format' => null, 'altFormat' => null, 'min' => null, 'max' => null, 'locale' => 'id', 'options' => [],
])
@php
    $f = \Semeton\Kit\Support\Field::make($attributes, $name, $id, $error, $errors ?? null);
    $cfg = array_filter(compact('mode', 'time', 'timeOnly', 'format', 'altFormat', 'min', 'max', 'locale', 'options'), fn ($v) => $v !== null && $v !== false && $v !== []);
@endphp
<x-sk::field :label="$label" :for="$f->id" :hint="$hint" :error="$f->error" :required="$required" :class="$attributes->get('class')" :data-input="$variant">
    <div wire:ignore x-data="skDatepicker(@js((object) $cfg))" class="sk-input-group has-start">
        <span class="sk-input-icon is-start"><x-sk::icon :name="$timeOnly ? 'clock' : 'calendar'" /></span>
        <input x-ref="input" type="text" id="{{ $f->id }}" placeholder="{{ $placeholder }}" autocomplete="off"
            @if($f->name && ! $f->wire) name="{{ $f->name }}" @endif
            @if(! is_null($f->value($value))) value="{{ $f->value($value) }}" @endif
            @if($required) required @endif
            @if($f->error) aria-invalid="true" @endif
            @if($f->describedBy($hint)) aria-describedby="{{ $f->describedBy($hint) }}" @endif
            {{ $attributes->except(['class', 'id', 'name'])->class(['sk-input']) }}>
    </div>
</x-sk::field>
