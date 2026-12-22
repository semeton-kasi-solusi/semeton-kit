{{--
  Daftar. Isi dengan <x-sk::list-item>.
   - variant : null (garis pemisah, cocok di <x-sk::card flush>) | bordered | separated
   - ordered : bernomor (<ol>)
--}}
@props(['variant' => null, 'ordered' => false])
@php $tag = $ordered ? 'ol' : 'ul'; @endphp
<{{ $tag }} role="list" {{ $attributes->class(['sk-list', "sk-list-{$variant}" => $variant, 'is-ordered' => $ordered]) }}>{{ $slot }}</{{ $tag }}>
