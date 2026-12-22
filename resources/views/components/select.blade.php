@props([
    'label' => null, 'hint' => null, 'name' => null, 'id' => null, 'error' => null, 'variant' => null, 'required' => false,
    'options' => [],          // ['val' => 'Label'] | [['value'=>,'label'=>,'description'=>]] | ['Grup' => ['val' => 'Label']]
    'value' => null,          // nilai terpilih (string|array)
    'selected' => [],         // untuk mode url: ['id' => 'Label'] agar nilai awal tampil
    'placeholder' => null,
    'searchable' => false,    // pakai Tom Select untuk opsi statis
    'url' => null,            // serverside (Tom Select + virtual scroll)
    'multiple' => false,
    'tags' => false,          // boleh menambah opsi baru
    'clearable' => false,
    'dependsOn' => null,      // nama field induk (select bertingkat)
    'dependsParam' => null,   // nama parameter ke server untuk nilai induk (default = dependsOn)
    'params' => [],           // parameter tambahan ke url
    'minChars' => 0,
    'perPage' => 20,
    'size' => null,
])
@php
    $f = \Semeton\Kit\Support\Field::make($attributes, $name, $id, $error, $errors ?? null);
    $enhanced = $searchable || $url || $tags || $multiple;
    $current = collect((array) $f->value($value))->map(fn ($v) => (string) $v)->all();
    $norm = function ($opts) {
        $out = [];
        foreach ($opts as $k => $v) {
            if (is_array($v) && array_key_exists('value', $v)) { $out[] = $v; }
            elseif (is_array($v)) { $out[] = ['group' => $k, 'options' => collect($v)->map(fn ($l, $val) => ['value' => $val, 'label' => $l])->values()->all()]; }
            else { $out[] = ['value' => $k, 'label' => $v]; }
        }
        return $out;
    };
    $items = $norm($options);
    foreach ($selected as $sv => $sl) {
        if (! in_array((string) $sv, collect($items)->pluck('value')->map(fn ($x) => (string) $x)->all(), true)) {
            $items[] = ['value' => $sv, 'label' => $sl];
            $current[] = (string) $sv;
        }
    }
    $fieldName = $f->name && ! $f->wire ? ($multiple && ! str_ends_with($f->name, '[]') ? $f->name.'[]' : $f->name) : null;
    $cfg = array_filter([
        'url' => $url, 'tags' => $tags, 'clearable' => $clearable, 'placeholder' => $placeholder, 'size' => $size,
        'dependsOn' => $dependsOn, 'dependsParam' => $dependsParam, 'params' => $params ?: null, 'minChars' => $minChars ?: null, 'perPage' => $url ? $perPage : null,
    ], fn ($v) => $v !== null && $v !== false);
@endphp
<x-sk::field :label="$label" :for="$f->id" :hint="$hint" :error="$f->error" :required="$required" :class="$attributes->get('class')" :data-input="$variant">
    <div @if($enhanced) wire:ignore x-data="skSelect(@js((object) $cfg))" @endif>
        <select id="{{ $f->id }}" @if($enhanced) x-ref="select" @endif
            @if($fieldName) name="{{ $fieldName }}" @endif
            @if($multiple) multiple @endif
            @if($required) required @endif
            @if($placeholder) placeholder="{{ $placeholder }}" @endif
            @if($f->error) aria-invalid="true" @endif
            @if($f->describedBy($hint)) aria-describedby="{{ $f->describedBy($hint) }}" @endif
            {{ $attributes->except(['class', 'id', 'name'])->class(['sk-select' => ! $enhanced, "sk-input-{$size}" => $size && ! $enhanced]) }}>
            @if ($placeholder && ! $multiple)<option value="">{{ $enhanced ? '' : $placeholder }}</option>@endif
            @foreach ($items as $it)
                @if (isset($it['group']))
                    <optgroup label="{{ $it['group'] }}">
                        @foreach ($it['options'] as $o)
                            <option value="{{ $o['value'] }}" @selected(in_array((string) $o['value'], $current, true))>{{ $o['label'] }}</option>
                        @endforeach
                    </optgroup>
                @else
                    <option value="{{ $it['value'] }}" @selected(in_array((string) $it['value'], $current, true)) @if(!empty($it['description'])) data-description="{{ $it['description'] }}" @endif>{{ $it['label'] }}</option>
                @endif
            @endforeach
            {{ $slot }}
        </select>
    </div>
</x-sk::field>
