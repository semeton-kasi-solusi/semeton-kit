<x-sk::card>
    <div class="grid gap-6 lg:grid-cols-2">
        <x-sk::gallery :images="collect(range(1, 6))->map(fn ($i) => ['src' => '/samples/foto-'.$i.'.jpg', 'alt' => 'Contoh gambar '.$i])->all()" />
        <div class="grid gap-2">
            <x-sk::file url="/samples/laporan.pdf" name="laporan-bulanan.pdf" size="2 KB" meta="3 halaman" />
            <x-sk::file url="/samples/foto-3.jpg" name="foto-lapangan.jpg" size="50 KB" />
            <x-sk::file url="/samples/rekap.xlsx" name="rekap-pelanggan.xlsx" size="16 B" meta="Pratinjau Office butuh LibreOffice" />
        </div>
    </div>
</x-sk::card>
