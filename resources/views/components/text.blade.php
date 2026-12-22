{{--
  Teks. size: lead | sm | xs. tone: muted | subtle | primary | secondary | success | warning | danger | info. weight: medium | semibold | bold.
  <x-sk::text size="sm" tone="muted">Keterangan</x-sk::text>   as="span" untuk teks di dalam kalimat.
--}}
@props(['as' => 'p', 'size' => null, 'tone' => null, 'weight' => null, 'mono' => false, 'truncate' => false])
<{{ $as }} {{ $attributes->class(['sk-text', "sk-text-{$size}" => $size, "is-{$tone}" => $tone, "is-{$weight}" => $weight, 'is-mono' => $mono, 'is-truncate' => $truncate]) }}>{{ $slot }}</{{ $as }}>
