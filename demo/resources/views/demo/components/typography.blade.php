<div class="grid gap-4 lg:grid-cols-2 items-start">
    <x-sk::card title="Judul & teks">
        <div class="grid gap-3">
            @foreach ([1 => 'Judul halaman', 2 => 'Judul bagian', 3 => 'Subbagian', 4 => 'Judul kelompok', 5 => 'Judul kecil', 6 => 'Judul label'] as $n => $t)
                <x-sk::heading level="3" :size="$n">{{ $t }} (size {{ $n }})</x-sk::heading>
            @endforeach
            <hr class="sk-divider" style="margin-block:.25rem">
            <x-sk::text size="lead">Teks pengantar (lead) untuk membuka halaman atau bagian.</x-sk::text>
            <x-sk::text>Teks biasa dengan <x-sk::link href="#typography">tautan</x-sk::link> dan <x-sk::link href="https://laravel.com" external>tautan luar</x-sk::link>.</x-sk::text>
            <x-sk::text size="sm" tone="muted">Teks kecil untuk keterangan.</x-sk::text>
            <div class="demo-row">
                @foreach (['primary', 'secondary', 'success', 'warning', 'danger', 'info'] as $t)<x-sk::text as="span" :tone="$t" weight="medium">{{ $t }}</x-sk::text>@endforeach
                <x-sk::text as="span" size="sm" mono>PGW-0218</x-sk::text>
            </div>
        </div>
    </x-sk::card>
    <x-sk::card title="Prose" description="Untuk artikel, pengumuman, atau hasil editor.">
        <x-sk::prose>
            <h2>Pengumuman libur</h2>
            <p>Kantor tutup pada <strong>25 Desember</strong>. Baca <a href="#typography">ketentuan lengkap</a> sebelum mengajukan cuti.</p>
            <ul><li>Ajukan paling lambat H-3</li><li>Isi kode <code>CUTI-12</code></li></ul>
            <blockquote><p>Layanan darurat tetap berjalan 24 jam.</p></blockquote>
            <table><thead><tr><th>Unit</th><th>Jadwal</th></tr></thead><tbody><tr><td>Pelayanan</td><td>Piket</td></tr><tr><td>Keuangan</td><td>Libur</td></tr></tbody></table>
        </x-sk::prose>
    </x-sk::card>
</div>
