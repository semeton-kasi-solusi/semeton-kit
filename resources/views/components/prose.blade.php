{{--
  Konten panjang / hasil editor (artikel, pengumuman): menata h1-h6, p, ul, ol, a, blockquote, code, table, img.
  Konten dari pengguna atau editor: <x-sk::prose :html="$artikel->isi" />, HTML-nya dibersihkan otomatis.
  Isi slot TIDAK dibersihkan.
--}}
@props(['html' => null])
<div {{ $attributes->class(['sk-prose']) }}>{!! is_null($html) ? '' : \Semeton\Kit\Support\Html::clean($html) !!}{{ $slot }}</div>
