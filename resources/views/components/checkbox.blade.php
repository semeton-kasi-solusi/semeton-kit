{{-- variant: null (kotak) | soft | card | chip --}}
@props(['label' => null, 'description' => null, 'name' => null, 'id' => null, 'value' => '1', 'checked' => false, 'error' => null, 'switch' => false, 'variant' => null])
@php
    $f = \Semeton\Kit\Support\Field::make($attributes, $name, $id, $error, $errors ?? null);
    $isArray = str_ends_with($f->name, '[]');
    $old = $f->wire ? null : old($f->key);
    $isChecked = $f->wire ? $checked : (is_null($old) ? (session()->hasOldInput() ? false : $checked) : ($isArray ? in_array((string) $value, array_map('strval', (array) $old), true) : (bool) $old));
    $id = $isArray ? $f->id.'-'.\Illuminate\Support\Str::slug((string) $value) : $f->id;
@endphp
<div {{ $attributes->only('class')->class(['sk-field']) }}>
    <label @class(['sk-check', "is-{$variant}" => $variant && ! $switch]) for="{{ $id }}">
        <input type="checkbox" id="{{ $id }}" value="{{ $value }}"
            @if($f->name && ! $f->wire) name="{{ $f->name }}" @endif
            @checked($isChecked)
            @if($f->error) aria-invalid="true" @endif
            {{ $attributes->except(['class', 'id', 'name'])->class([$switch ? 'sk-switch' : 'sk-checkbox']) }}>
        @if ($label || $description)
            <span>{{ $label }}@if($description)<span class="sk-check-desc">{{ $description }}</span>@endif</span>
        @endif
    </label>
    @if ($f->error && ! $isArray)<p class="sk-error">{{ $f->error }}</p>@endif
</div>
