@props(['label'])
<div {{ $attributes->class(['sk-dl-item']) }}><dt>{{ $label }}</dt><dd>{{ trim($slot) !== '' ? $slot : '—' }}</dd></div>
