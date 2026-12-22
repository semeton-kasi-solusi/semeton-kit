@props([
    'label' => null, 'hint' => null, 'name' => null, 'id' => null, 'error' => null, 'variant' => null,
    'value' => null, 'rows' => 3, 'required' => false, 'autosize' => false, 'maxlength' => null, 'counter' => null,
])
@php
    $f = \Semeton\Kit\Support\Field::make($attributes, $name, $id, $error, $errors ?? null);
    $showCounter = $counter ?? (bool) $maxlength;
@endphp
<x-sk::field :label="$label" :for="$f->id" :required="$required" :class="$attributes->get('class')" :data-input="$variant"
    x-data="skTextarea({ autosize: {{ $autosize ? 'true' : 'false' }}, max: {{ (int) $maxlength ?: 'null' }} })">
    <textarea x-ref="ta" id="{{ $f->id }}" rows="{{ $rows }}"
        @if($f->name && ! $f->wire) name="{{ $f->name }}" @endif
        @if($maxlength) maxlength="{{ $maxlength }}" @endif
        @if($required) required @endif
        @if($f->error) aria-invalid="true" @endif
        @if($f->describedBy($hint)) aria-describedby="{{ $f->describedBy($hint) }}" @endif
        {{ $attributes->except(['class', 'id', 'name'])->class(['sk-textarea', 'is-autosize' => $autosize]) }}>{{ $f->value($value ?? (trim($slot) !== '' ? $slot : null)) }}</textarea>
    @if ($f->error || $hint || $showCounter)
        <div class="sk-textarea-meta">
            @if ($f->error)<p class="sk-error" id="{{ $f->id }}-error">{{ $f->error }}</p>
            @elseif ($hint)<p class="sk-hint" id="{{ $f->id }}-hint">{{ $hint }}</p>@endif
            @if ($showCounter)
                <span class="sk-counter" :class="max && count > max && 'is-over'" aria-live="polite"><span x-text="count">0</span>@if($maxlength)/{{ $maxlength }}@endif</span>
            @endif
        </div>
    @endif
</x-sk::field>
