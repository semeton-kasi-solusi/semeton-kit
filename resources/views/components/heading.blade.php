{{--
  Judul. level = tag (h1-h6) untuk struktur halaman; size = ukuran tampilan (1-6) bila perlu berbeda dari level.
  <x-sk::heading level="2" size="3">Data pegawai</x-sk::heading>
--}}
@props(['level' => 2, 'size' => null])
@php
    $level = min(max((int) $level, 1), 6);
    $size = min(max((int) ($size ?? $level), 1), 6);
@endphp
<h{{ $level }} {{ $attributes->class(['sk-heading', "sk-h{$size}"]) }}>{{ $slot }}</h{{ $level }}>
