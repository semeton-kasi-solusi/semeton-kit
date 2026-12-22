<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <x-sk::stat label="Pegawai aktif" value="248" icon="users" delta="12%" trend="up" hint="dari bulan lalu" />
    <x-sk::stat label="Hadir hari ini" value="231" icon="success" variant="success" delta="3%" trend="down" hint="dari kemarin" />
    <x-sk::stat label="Keluhan masuk" value="18" icon="warning" variant="warning" delta="4%" trend="up" inverse hint="dari pekan lalu" />
    <x-sk::stat label="Dokumen" value="1.204" icon="file" variant="violet" hint="Klik untuk membuka tabel" :href="route('demo.table')" />
</div>
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ([null => 'Default', 'soft' => 'Soft', 'outline' => 'Outline', 'elevated' => 'Elevated', 'primary' => 'Primary', 'secondary' => 'Secondary', 'success' => 'Success', 'warning' => 'Warning'] as $v => $l)
        <x-sk::card :variant="$v ?: null" :title="$l"><p class="text-sm text-muted">Isi card varian {{ strtolower($l) }}.</p></x-sk::card>
    @endforeach
</div>
<div class="grid gap-4 md:grid-cols-3 items-start">
    <x-sk::card image="/samples/foto-1.jpg" image-alt="Contoh foto kegiatan" title="Card bergambar" description="Gambar 16:9 di bagian atas.">
        <p class="text-sm text-muted">Cocok untuk berita, produk, atau galeri.</p>
        <x-slot:footer><x-sk::button size="sm">Bagikan</x-sk::button><x-sk::button size="sm" variant="primary">Baca</x-sk::button></x-slot:footer>
    </x-sk::card>
    <div class="grid gap-4">
        <x-sk::card icon="users" title="Data pegawai" description="Seluruh card ini bisa diklik." :href="route('demo.table')" />
        <x-sk::card icon="settings" title="Dengan aksi" description="Tombol tetap bisa diklik terpisah." :href="route('demo.navigation')">
            <x-slot:actions><x-sk::button size="sm" x-data x-on:click="SK.toast.success('Tombol diklik')">Aksi</x-sk::button></x-slot:actions>
        </x-sk::card>
    </div>
    <div class="grid gap-4">
        <x-sk::card collapsible title="Card lipat" description="Klik judul untuk menutup."><p class="text-sm text-muted">Isi yang bisa disembunyikan.</p></x-sk::card>
        <x-sk::card collapsible :open="false" icon="filter" title="Tertutup di awal"><p class="text-sm text-muted">Isi filter lanjutan.</p></x-sk::card>
    </div>
</div>
