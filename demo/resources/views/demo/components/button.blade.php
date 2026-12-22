<x-sk::card>
    <div class="grid gap-4">
        <div class="demo-row">
            <x-sk::button variant="primary" icon="plus">Tambah data</x-sk::button>
            <x-sk::button variant="secondary">Sekunder</x-sk::button>
            <x-sk::button>Default</x-sk::button>
            <x-sk::button variant="soft">Soft</x-sk::button>
            <x-sk::button variant="ghost">Ghost</x-sk::button>
            <x-sk::button variant="info">Info</x-sk::button>
            <x-sk::button variant="warning">Peringatan</x-sk::button>
            <x-sk::button variant="danger" icon="trash">Hapus</x-sk::button>
            <x-sk::button variant="success">Setujui</x-sk::button>
            <x-sk::button variant="link">Tautan</x-sk::button>
        </div>
        <div class="demo-row">
            <x-sk::button size="sm" variant="primary">Kecil</x-sk::button>
            <x-sk::button variant="primary">Normal</x-sk::button>
            <x-sk::button size="lg" variant="primary">Besar</x-sk::button>
            <x-sk::button square icon="settings" aria-label="Pengaturan" />
            <x-sk::button variant="primary" loading>Menyimpan</x-sk::button>
            <x-sk::button disabled>Nonaktif</x-sk::button>
            <div class="sk-btn-group"><x-sk::button aria-pressed="true">Hari</x-sk::button><x-sk::button>Minggu</x-sk::button><x-sk::button>Bulan</x-sk::button></div>
        </div>
    </div>
</x-sk::card>
