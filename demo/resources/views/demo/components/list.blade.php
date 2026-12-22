<div class="grid gap-4 lg:grid-cols-2 items-start">
    <x-sk::card title="Pegawai baru" description="Baris bisa diklik." flush>
        <x-sk::list>
            <x-sk::list-item title="Baiq Nadia" description="UX Researcher" avatar="Baiq Nadia" meta="Hari ini" :href="route('demo.table')" />
            <x-sk::list-item title="Lalu Fajar" description="Backend Engineer" avatar="Lalu Fajar" meta="Kemarin" :href="route('demo.table')" active />
            <x-sk::list-item title="Dewi Lestari" description="Akuntan" avatar-src="/samples/foto-2.jpg" avatar="Dewi Lestari" :href="route('demo.table')">
                <x-slot:actions><x-sk::button size="sm" x-data x-on:click="SK.toast.success('Pesan dibuka')">Pesan</x-sk::button></x-slot:actions>
            </x-sk::list-item>
        </x-sk::list>
    </x-sk::card>
    <x-sk::list variant="separated">
        <x-sk::list-item icon="success" icon-variant="success" title="Laporan disetujui" description="Rekap November sudah final." meta="09.12" />
        <x-sk::list-item icon="warning" icon-variant="warning" title="Dokumen hampir habis masa berlakunya" description="3 dokumen perlu diperbarui." meta="08.40" />
        <x-sk::list-item icon="danger" icon-variant="danger" title="Impor gagal" description="Baris 14 tidak memiliki email." meta="Kemarin" />
    </x-sk::list>
    <x-sk::list variant="bordered" ordered>
        <x-sk::list-item title="Isi data pegawai" />
        <x-sk::list-item title="Unggah dokumen" />
        <x-sk::list-item title="Tunggu verifikasi" />
    </x-sk::list>
    <x-sk::card title="Detail pegawai">
        <x-sk::description-list :items="['Nama' => 'Baiq Nadia', 'Email' => 'baiq.nadia@contoh.test', 'Telepon' => null]">
            <x-sk::description-item label="Status"><x-sk::badge variant="success">Aktif</x-sk::badge></x-sk::description-item>
        </x-sk::description-list>
    </x-sk::card>
</div>
