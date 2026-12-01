{{-- Pembungkus label + kontrol + hint + error. Dipakai oleh komponen form lain. --}}
@props(['label' => null, 'for' => null, 'hint' => null, 'error' => null, 'required' => false, 'counter' => null])
<div {{ $attributes->class(['sk-field']) }}>
    @if ($label)
        <label class="sk-label" @if($for) for="{{ $for }}" @endif>{{ $label }}@if($required)<span class="sk-req" aria-hidden="true">*</span>@endif</label>
    @endif
    {{ $slot }}
    @if ($error)
        <p class="sk-error" id="{{ $for }}-error">{{ $error }}</p>
    @elseif ($hint)
        <p class="sk-hint" id="{{ $for }}-hint">{{ $hint }}</p>
    @endif
</div>
