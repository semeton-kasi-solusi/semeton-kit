{{-- Grup radio / checkbox dari array opsi. type="radio" | "checkbox"; variant="soft|outline|card|chip|segment" --}}
@props(['label' => null, 'hint' => null, 'name' => null, 'type' => 'radio', 'options' => [], 'value' => null, 'inline' => false, 'error' => null, 'required' => false, 'variant' => null])
@php
    $f = \Semeton\Kit\Support\Field::make($attributes, $name, null, $error, $errors ?? null);
    $current = array_map('strval', (array) $f->value($value));
    $inputName = $type === 'checkbox' && $f->name && ! str_ends_with($f->name, '[]') ? $f->name.'[]' : $f->name;
    $pass = $attributes->except(['class']);
@endphp
<fieldset {{ $attributes->only('class')->class(['sk-field']) }} style="border:0;padding:0;margin:0;min-width:0">
    @if ($label)<legend class="sk-label" style="margin-bottom:.375rem">{{ $label }}@if($required)<span class="sk-req">*</span>@endif</legend>@endif
    <div @class(['sk-choice-group', 'is-inline' => $inline, "is-{$variant}" => $variant]) role="{{ $type === 'radio' ? 'radiogroup' : 'group' }}">
        @foreach ($options as $val => $opt)
            @php
                $lbl = is_array($opt) ? ($opt['label'] ?? $val) : $opt;
                $desc = is_array($opt) ? ($opt['description'] ?? null) : null;
                $off = is_array($opt) && ! empty($opt['disabled']);
                $oid = 'sk-'.\Illuminate\Support\Str::slug($f->key.'-'.$val);
            @endphp
            <label @class(['sk-check', "is-{$variant}" => $variant]) for="{{ $oid }}">
                <input type="{{ $type }}" id="{{ $oid }}" value="{{ $val }}" class="{{ $type === 'radio' ? 'sk-radio' : 'sk-checkbox' }}"
                    @if($inputName && ! $f->wire) name="{{ $inputName }}" @endif
                    @checked(in_array((string) $val, $current, true))
                    @disabled($off)
                    @if($f->error) aria-invalid="true" @endif {{ $pass }}>
                <span>{{ $lbl }}@if($desc)<span class="sk-check-desc">{{ $desc }}</span>@endif</span>
            </label>
        @endforeach
    </div>
    @if ($f->error)<p class="sk-error">{{ $f->error }}</p>@elseif($hint)<p class="sk-hint">{{ $hint }}</p>@endif
</fieldset>
