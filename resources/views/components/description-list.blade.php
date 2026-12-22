{{--
  Label: nilai untuk halaman detail.
  <x-sk::description-list :items="['Nama' => $e->name, 'NIP' => $e->nip]" :cols="2" />
  Nilai kosong tampil sebagai "—". stacked: label di atas nilai. Isi kustom: <x-sk::description-item label="Status">...</x-sk::description-item>
--}}
@props(['items' => [], 'cols' => 1, 'stacked' => false])
<dl {{ $attributes->class(['sk-dl', 'is-stacked' => $stacked])->merge(['style' => '--cols:'.(int) $cols]) }}>
    @foreach ($items as $label => $value)
        <x-sk::description-item :label="$label">{{ $value }}</x-sk::description-item>
    @endforeach
    {{ $slot }}
</dl>
