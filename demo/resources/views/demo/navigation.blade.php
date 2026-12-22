<x-layouts.demo title="Navigasi" :breadcrumb="[['label' => 'Panduan'], ['label' => 'Navigasi']]">
    <x-sk::page-header title="Navigasi" description="Shell aplikasi (sidebar + topbar), breadcrumb, page header, dan tabs.">
        <x-slot:actions>
            <x-sk::button icon="layout" data-sk-sidebar-toggle>Ciutkan / lebarkan sidebar</x-sk::button>
        </x-slot:actions>
    </x-sk::page-header>

    <div class="grid gap-6">
        <x-sk::card title="Sidebar" description="Lebar 240px; bisa diciutkan jadi ikon (diingat browser). Di bawah 1024px berubah menjadi drawer dengan backdrop.">
            <ul class="grid gap-2 text-sm" style="color:var(--sk-muted);padding-left:1rem;list-style:disc">
                <li>Item aktif otomatis dari <code>match</code> (pola route) atau URL yang sama dengan <code>href</code>.</li>
                <li>Submenu memakai <code>&lt;details&gt;</code> bawaan, terbuka otomatis bila anaknya aktif.</li>
                <li>Saat diciutkan: label tampil sebagai tooltip, badge menjadi titik, klik grup akan melebarkan sidebar.</li>
                <li>Tombol <span class="sk-kbd">data-sk-sidebar-toggle</span> di mana saja bisa membuka/menutup sidebar; <span class="sk-kbd">Esc</span> menutup drawer.</li>
            </ul>
        </x-sk::card>

        <x-sk::card title="Tabs" description="Garis bawah (default) atau pills. Navigasi keyboard: panah kiri/kanan, Home, End.">
            <div class="grid gap-8">
                <x-sk::tabs :tabs="['profil' => 'Profil', 'dokumen' => ['label' => 'Dokumen', 'icon' => 'file', 'badge' => 3], 'riwayat' => 'Riwayat', 'arsip' => ['label' => 'Arsip', 'disabled' => true]]" hash>
                    <x-sk::tab-panel name="profil">
                        <div class="sk-form-grid" style="--cols:2">
                            <x-sk::input label="Nama" name="t_name" value="Baiq Nadia" />
                            <x-sk::input label="Email" name="t_email" value="baiq.nadia@contoh.test" />
                        </div>
                    </x-sk::tab-panel>
                    <x-sk::tab-panel name="dokumen">
                        <div class="grid gap-2 md:grid-cols-2">
                            <x-sk::file url="/samples/laporan.pdf" name="sk-pengangkatan.pdf" size="2 KB" />
                            <x-sk::file url="/samples/foto-3.jpg" name="ktp.jpg" size="50 KB" />
                        </div>
                    </x-sk::tab-panel>
                    <x-sk::tab-panel name="riwayat"><x-sk::empty icon="clock" title="Belum ada riwayat" /></x-sk::tab-panel>
                </x-sk::tabs>

                <x-sk::tabs variant="pills" :tabs="['harian' => 'Harian', 'mingguan' => 'Mingguan', 'bulanan' => 'Bulanan']" active="mingguan">
                    <x-sk::tab-panel name="harian"><p class="text-sm" style="color:var(--sk-muted)">Ringkasan harian.</p></x-sk::tab-panel>
                    <x-sk::tab-panel name="mingguan"><p class="text-sm" style="color:var(--sk-muted)">Ringkasan mingguan.</p></x-sk::tab-panel>
                    <x-sk::tab-panel name="bulanan"><p class="text-sm" style="color:var(--sk-muted)">Ringkasan bulanan.</p></x-sk::tab-panel>
                </x-sk::tabs>

                <div>
                    <div class="sk-label mb-2">Tabs berupa link (pindah halaman)</div>
                    <x-sk::tabs :links="[
                        ['label' => 'Tabel API', 'href' => route('demo.table'), 'icon' => 'table'],
                        ['label' => 'Tabel Blade', 'href' => route('demo.blade-table')],
                        ['label' => 'Livewire', 'href' => route('demo.livewire'), 'badge' => 'Baru'],
                    ]" />
                </div>
            </div>
        </x-sk::card>

        <x-sk::card title="Breadcrumb & page header">
            <div class="grid gap-5">
                <x-sk::breadcrumb :home="route('demo.components')" :items="[['label' => 'Pegawai', 'href' => route('demo.table')], ['label' => 'Baiq Nadia', 'href' => '#'], ['label' => 'Ubah']]" />
                <div class="sk-card" style="padding:1rem;box-shadow:none;background:var(--sk-surface-2)">
                    <x-sk::page-header title="Baiq Nadia" description="PGW-0021 · Frontend Engineer · Engineering" style="margin:0">
                        <div class="demo-row" style="margin-top:.5rem"><x-sk::badge variant="success" dot>Aktif</x-sk::badge><x-sk::badge>Mataram</x-sk::badge></div>
                        <x-slot:actions>
                            <x-sk::button icon="pencil">Ubah</x-sk::button>
                            <x-sk::dropdown align="end">
                                <x-slot:trigger><x-sk::button square icon="more" aria-label="Aksi lain" /></x-slot:trigger>
                                <x-sk::menu-item icon="download">Unduh profil</x-sk::menu-item>
                                <x-sk::menu-item icon="trash" danger data-sk-confirm="Nonaktifkan pegawai?">Nonaktifkan</x-sk::menu-item>
                            </x-sk::dropdown>
                        </x-slot:actions>
                    </x-sk::page-header>
                </div>
            </div>
        </x-sk::card>
    </div>
</x-layouts.demo>
