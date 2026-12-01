{{--
  <x-sk::dropdown align="end">
      <x-slot:trigger><x-sk::button square size="sm" icon="more" aria-label="Aksi" /></x-slot:trigger>
      <x-sk::menu-item href="..." icon="pencil">Ubah</x-sk::menu-item>
      <x-sk::menu-item danger icon="trash" data-sk-confirm="Hapus data?">Hapus</x-sk::menu-item>
  </x-sk::dropdown>
--}}
@props(['align' => 'start', 'width' => null])
<div {{ $attributes->class(['sk-dropdown']) }} x-data="skDropdown({ align: '{{ $align }}' })" x-on:keydown="open && onKey($event)">
    <span x-ref="trigger" x-on:click="toggle()" style="display:inline-flex" :aria-expanded="open">{{ $trigger }}</span>
    <template x-teleport="body">
        <div class="sk-menu" x-ref="menu" x-show="open" x-cloak role="menu"
            x-on:click.outside="if (! $refs.trigger.contains($event.target)) close()" x-on:click="if ($event.target.closest('.sk-menu-item')) close()"
            x-on:keydown="onKey($event)" @if($width) style="min-width: {{ $width }}" @endif>
            {{ $slot }}
        </div>
    </template>
</div>
