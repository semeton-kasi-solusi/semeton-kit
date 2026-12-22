<x-sk::card>
    <div class="demo-row">
        <x-sk::dropdown>
            <x-slot:trigger><x-sk::button icon-end="chevron-down">Aksi</x-sk::button></x-slot:trigger>
            <x-sk::menu-item icon="eye">Lihat detail</x-sk::menu-item>
            <x-sk::menu-item icon="pencil">Ubah</x-sk::menu-item>
            <x-sk::menu-item icon="copy">Duplikat</x-sk::menu-item>
            <x-sk::menu-separator />
            <x-sk::menu-item icon="trash" danger data-sk-confirm="Hapus data ini?">Hapus</x-sk::menu-item>
        </x-sk::dropdown>
        <form method="GET" class="demo-row">
            <x-sk::filter label="Status" name="status" submit :options="['active' => 'Aktif', 'intern' => 'Magang']" />
        </form>
    </div>
</x-sk::card>
