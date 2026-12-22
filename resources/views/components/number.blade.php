{{-- Input angka. variant: null (panah tumpuk) | sides (- dan + di sisi) | round (tombol bulat) | plain (tanpa tombol) --}}
@props([
    'label' => null, 'hint' => null, 'name' => null, 'id' => null, 'error' => null, 'required' => false,
    'value' => null, 'min' => null, 'max' => null, 'step' => 1, 'suffix' => null, 'size' => null, 'variant' => null,
])
@php
    $f = \Semeton\Kit\Support\Field::make($attributes, $name, $id, $error, $errors ?? null);
    $val = $f->value($value);
    $sides = in_array($variant, ['sides', 'round'], true);
@endphp
<x-sk::field :label="$label" :for="$f->id" :hint="$hint" :error="$f->error" :required="$required" :class="$attributes->get('class')">
    <div @class(['sk-number', "is-{$variant}" => $variant, "is-{$size}" => $size]) @if($variant !== 'plain') x-data="skNumber" x-on:pointerenter="refresh()" @endif>
        @if ($sides)<button type="button" tabindex="-1" aria-label="Kurangi" x-on:click="step(-1)" x-bind:disabled="atMin"><x-sk::icon name="minus" /></button>@endif
        <input type="number" id="{{ $f->id }}" step="{{ $step }}" inputmode="{{ is_numeric($step) && floor((float) $step) == (float) $step ? 'numeric' : 'decimal' }}"
            @if($variant !== 'plain') x-ref="input" x-on:input="refresh()" @endif
            @if(! is_null($min)) min="{{ $min }}" @endif
            @if(! is_null($max)) max="{{ $max }}" @endif
            @if($f->name && ! $f->wire) name="{{ $f->name }}" @endif
            @if(! is_null($val)) value="{{ $val }}" @endif
            @if($required) required @endif
            @if($f->error) aria-invalid="true" @endif
            @if($f->describedBy($hint)) aria-describedby="{{ $f->describedBy($hint) }}" @endif
            {{ $attributes->except(['class', 'id', 'name']) }}>
        @if ($suffix)<span class="sk-number-unit">{{ $suffix }}</span>@endif
        @if ($sides)
            <button type="button" tabindex="-1" aria-label="Tambah" x-on:click="step(1)" x-bind:disabled="atMax"><x-sk::icon name="plus" /></button>
        @elseif ($variant !== 'plain')
            <span class="sk-number-steps">
                <button type="button" tabindex="-1" aria-label="Tambah" x-on:click="step(1)" x-bind:disabled="atMax"><x-sk::icon name="chevron-up" /></button>
                <button type="button" tabindex="-1" aria-label="Kurangi" x-on:click="step(-1)" x-bind:disabled="atMin"><x-sk::icon name="chevron-down" /></button>
            </span>
        @endif
    </div>
</x-sk::field>
