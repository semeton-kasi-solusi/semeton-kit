{{--
  Tabel presentasional (Blade biasa / Livewire). Untuk data dari controller atau komponen Livewire.
  <x-sk::table>
      <x-slot:head>
          <x-sk::th sort="name" :current="$sort" :dir="$dir" wire:click="sortBy('name')">Nama</x-sk::th>
      </x-slot:head>
      @foreach ($rows as $r) <tr><td>..</td></tr> @endforeach
  </x-sk::table>
--}}
@props(['striped' => false, 'compact' => false, 'loading' => false])
<div {{ $attributes->class(['sk-table-wrap']) }}>
    <table @class(['sk-table', 'sk-table-striped' => $striped, 'sk-table-compact' => $compact])>
        @isset($head)<thead><tr>{{ $head }}</tr></thead>@endisset
        <tbody>{{ $slot }}</tbody>
    </table>
    @if ($loading)
        {{-- Livewire: <x-sk::table loading wire:loading.class="..."> atau taruh spinner sendiri --}}
        <div class="sk-table-loading" wire:loading.flex style="display:none"><span class="sk-spinner"></span></div>
    @endif
</div>
