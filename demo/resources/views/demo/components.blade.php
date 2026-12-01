<x-layouts.demo title="Komponen">
    <div class="mb-8">
        <h1 class="text-2xl font-semibold">Komponen</h1>
        <p class="demo-p" style="margin:0">Satu tema yang compact dan minimalis untuk Laravel Blade &amp; Livewire. Coba ganti aksen dan mode gelap di kanan atas.</p>
    </div>

    <div class="grid gap-6">
        {{-- Palet --}}
        <section class="demo-section" id="palette">
            <x-sk::card title="Palet warna" description="Nada lembut (muted). Klik aksen untuk mencoba; status dipakai oleh badge, alert, dan toast.">
                <div class="grid gap-5">
                    <div>
                        <div class="sk-label mb-2">Aksen (data-accent)</div>
                        <div class="demo-row" x-data>
                            @foreach (['default' => ['Netral', '#292524'], 'slate' => ['Slate', '#475569'], 'steel' => ['Biru Baja', '#3f5f8a'], 'sage' => ['Sage', '#4d7565'], 'plum' => ['Plum', '#6d5a8e'], 'clay' => ['Terakota', '#9a5f45']] as $key => [$label, $hex])
                                <button type="button" class="sk-btn" x-on:click="document.documentElement.dataset.accent = '{{ $key }}'; try { localStorage.setItem('sk-accent', '{{ $key }}') } catch (e) {}">
                                    <span style="width:.875rem;height:.875rem;border-radius:9999px;background:{{ $hex }}"></span>{{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <div class="sk-label mb-2">Status</div>
                        <div class="grid gap-2 md:grid-cols-5" style="grid-template-columns:repeat(auto-fill,minmax(9rem,1fr))">
                            @foreach (['success' => 'Sukses', 'warning' => 'Peringatan', 'danger' => 'Bahaya', 'info' => 'Info', 'violet' => 'Ungu'] as $k => $l)
                                <div class="rounded-lg overflow-hidden border">
                                    <div style="height:2.5rem;background:var(--sk-{{ $k }})"></div>
                                    <div style="padding:.5rem .625rem;background:var(--sk-{{ $k }}-soft);color:var(--sk-{{ $k }}-soft-fg);font-size:var(--sk-text-sm);font-weight:500">{{ $l }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </x-sk::card>
        </section>

        {{-- Tombol --}}
        <section class="demo-section" id="button">
            <x-sk::card title="Tombol" description="Varian, ukuran, ikon, dan status loading.">
                <div class="grid gap-4">
                    <div class="demo-row">
                        <x-sk::button variant="primary" icon="plus">Tambah data</x-sk::button>
                        <x-sk::button>Default</x-sk::button>
                        <x-sk::button variant="soft">Soft</x-sk::button>
                        <x-sk::button variant="ghost">Ghost</x-sk::button>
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
                        <div class="sk-btn-group"><x-sk::button>Hari</x-sk::button><x-sk::button>Minggu</x-sk::button><x-sk::button>Bulan</x-sk::button></div>
                    </div>
                </div>
            </x-sk::card>
        </section>

        {{-- Badge, avatar, alert --}}
        <div class="grid gap-6 lg:grid-cols-2">
            <x-sk::card title="Badge & Avatar">
                <div class="grid gap-4">
                    <div class="demo-row">
                        <x-sk::badge>Default</x-sk::badge>
                        <x-sk::badge variant="primary">Primer</x-sk::badge>
                        <x-sk::badge variant="success">Aktif</x-sk::badge>
                        <x-sk::badge variant="warning">Kontrak Berakhir</x-sk::badge>
                        <x-sk::badge variant="danger">Ditolak</x-sk::badge>
                        <x-sk::badge variant="info">Magang</x-sk::badge>
                        <x-sk::badge variant="violet">Masa Percobaan</x-sk::badge>
                        <x-sk::badge variant="success" dot>Online</x-sk::badge>
                    </div>
                    <div class="demo-row">
                        <x-sk::avatar name="Baiq Nadia" size="sm" />
                        <x-sk::avatar name="Lalu Fajar" />
                        <x-sk::avatar src="/samples/foto-2.jpg" name="Foto" />
                        <x-sk::avatar name="Made Ayu" size="lg" />
                        <x-sk::avatar name="Tim IT" square />
                    </div>
                </div>
            </x-sk::card>
            <x-sk::card title="Alert">
                <div class="grid gap-2">
                    <x-sk::alert variant="info" title="Informasi">Jadwal pemeliharaan sistem pukul 22.00 WITA.</x-sk::alert>
                    <x-sk::alert variant="success">Data pelanggan berhasil diimpor.</x-sk::alert>
                    <x-sk::alert variant="warning" dismissible>Masa berlaku dokumen akan habis 3 hari lagi.</x-sk::alert>
                    <x-sk::alert variant="danger" title="Gagal menyimpan">Periksa kembali isian yang ditandai.</x-sk::alert>
                </div>
            </x-sk::card>
        </div>

        {{-- Form --}}
        <section class="demo-section" id="form">
            <form method="POST" action="{{ route('demo.submit') }}" enctype="multipart/form-data" data-sk-loading novalidate>
                @csrf
                <x-sk::card title="Form" description="Input, textarea, select (statis, pencarian, serverside, bertingkat), datepicker, pilihan, dan upload. Kirim kosong untuk melihat validasi.">
                    <div class="sk-form-grid" style="--cols:2">
                        <x-sk::input label="Nama lengkap" name="name" placeholder="cth. Baiq Nadia" required />
                        <x-sk::input label="Email" name="email" type="email" icon="mail" placeholder="nama@contoh.test" hint="Dipakai untuk notifikasi." required />
                        <x-sk::input label="Gaji pokok" name="salary" prefix="Rp" placeholder="0" inputmode="numeric" />
                        <x-sk::input label="Kata sandi" name="password" type="password" icon="lock" />

                        <x-sk::select label="Departemen (native)" name="department_id" :options="$departments" placeholder="Pilih departemen" required />
                        <x-sk::select label="Lokasi (dengan pencarian)" name="location" searchable clearable placeholder="Cari lokasi…"
                            :options="['Mataram' => 'Mataram', 'Jakarta' => 'Jakarta', 'Bandung' => 'Bandung', 'Surabaya' => 'Surabaya', 'Denpasar' => 'Denpasar']" />

                        <x-sk::select label="Atasan (serverside)" name="manager_id" :url="route('api.employees.select')" placeholder="Ketik nama atau nomor pegawai…" clearable hint="Data dimuat dari server, scroll untuk memuat lebih banyak." />
                        <x-sk::select label="Tim (multi)" name="team" multiple :url="route('api.employees.select')" placeholder="Pilih anggota tim…" />

                        <x-sk::select label="Departemen induk" name="dept_parent" :options="$departments" placeholder="Pilih departemen" />
                        <x-sk::select label="Jabatan (bergantung departemen)" name="position" :url="route('api.positions.select')" depends-on="dept_parent" depends-param="filter[department_id]" placeholder="Pilih departemen dulu" hint="Select bertingkat: nilai departemen dikirim ke server." />

                        <x-sk::select label="Keahlian (tag bebas)" name="skills" multiple tags placeholder="Ketik lalu Enter…" :options="['laravel' => 'Laravel', 'livewire' => 'Livewire', 'tailwind' => 'Tailwind CSS']" :value="['laravel']" />
                        <x-sk::datepicker label="Tanggal bergabung" name="joined_at" required />

                        <x-sk::datepicker label="Periode cuti (rentang)" name="leave" mode="range" placeholder="Pilih rentang tanggal" />
                        <x-sk::datepicker label="Jadwal rapat (tanggal & jam)" name="meeting_at" time placeholder="Pilih tanggal & jam" />
                    </div>

                    <div class="grid gap-4 mt-4">
                        <x-sk::textarea label="Catatan" name="bio" maxlength="200" autosize placeholder="Tulis catatan singkat…" hint="Tinggi menyesuaikan isi." />
                        <div class="grid gap-6 md:grid-cols-3">
                            <x-sk::choice-group label="Jenis kelamin" name="gender" :options="['l' => 'Laki-laki', 'p' => 'Perempuan']" inline />
                            <x-sk::choice-group label="Notifikasi" name="notify" type="checkbox" :options="['email' => 'Email', 'wa' => 'WhatsApp', 'sms' => 'SMS']" :value="['email']" />
                            <div class="grid gap-2">
                                <span class="sk-label">Preferensi</span>
                                <x-sk::switch name="public" label="Profil publik" description="Terlihat oleh semua pegawai." checked />
                                <x-sk::checkbox name="agree" label="Saya menyetujui ketentuan" />
                            </div>
                        </div>
                        <x-sk::upload label="Lampiran" name="files" multiple accept=".pdf,image/*" :max-size="2048" :max-files="5" />
                    </div>

                    <x-slot:footer>
                        <x-sk::button type="reset" variant="ghost">Reset</x-sk::button>
                        <x-sk::button type="submit" variant="primary">Simpan</x-sk::button>
                    </x-slot:footer>
                </x-sk::card>
            </form>
        </section>

        {{-- Feedback --}}
        <section class="demo-section" id="feedback">
            <x-sk::card title="Toast, konfirmasi & loading" description="Dipanggil dari JS (SK.toast, SK.confirm, SK.loading), atribut data-sk-confirm, atau event Livewire.">
                <div class="grid gap-4">
                    <div class="demo-row">
                        <x-sk::button x-data x-on:click="SK.toast.success('Perubahan tersimpan.')">Toast sukses</x-sk::button>
                        <x-sk::button x-data x-on:click="SK.toast.error({ title: 'Gagal', message: 'Koneksi ke server terputus.' })">Toast error</x-sk::button>
                        <x-sk::button x-data x-on:click="SK.toast.warning('Kuota penyimpanan hampir penuh.')">Toast peringatan</x-sk::button>
                        <x-sk::button x-data x-on:click="SK.toast.info({ title: 'Info', message: 'Versi baru tersedia.', duration: 0 })">Toast menetap</x-sk::button>
                    </div>
                    <div class="demo-row">
                        <x-sk::button x-data x-on:click="if (await $skConfirm({ title: 'Kirim laporan?', message: 'Laporan akan dikirim ke atasan.' })) SK.toast.success('Laporan terkirim')">Konfirmasi</x-sk::button>
                        <x-sk::button variant="danger" icon="trash" data-sk-confirm="Hapus data ini?" data-sk-confirm-message="Data yang dihapus tidak bisa dikembalikan." x-data x-on:click="SK.toast.success('Dihapus')">Hapus (data-sk-confirm)</x-sk::button>
                        <x-sk::button x-data x-on:click="SK.loading.wrap(new Promise(r => setTimeout(r, 1500)), 'Memproses data…')">Overlay loading</x-sk::button>
                        <x-sk::button variant="primary" x-data="{ busy: false }" x-bind:class="busy && 'is-loading'" x-on:click="busy = true; setTimeout(() => busy = false, 1500)">Tombol loading</x-sk::button>
                    </div>
                    <div class="grid gap-6 md:grid-cols-3 items-center">
                        <div class="demo-row"><x-sk::spinner size="sm" /><x-sk::spinner /><x-sk::spinner size="lg" /></div>
                        <div class="flex items-center gap-3"><x-sk::skeleton circle width="2.25rem" /><x-sk::skeleton :lines="2" class="grow" /></div>
                        <x-sk::skeleton :lines="3" />
                    </div>
                </div>
            </x-sk::card>
        </section>

        {{-- Modal & dropdown --}}
        <div class="grid gap-6 lg:grid-cols-2">
            <x-sk::card title="Modal">
                <div class="demo-row">
                    <x-sk::button data-sk-modal-open="modal-demo">Buka modal</x-sk::button>
                    <x-sk::button data-sk-modal-open="modal-form" variant="primary" icon="plus">Modal form</x-sk::button>
                </div>
            </x-sk::card>
            <x-sk::card title="Dropdown & filter">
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
        </div>

        {{-- Viewer --}}
        <section class="demo-section" id="viewer">
            <x-sk::card title="Image & document viewer" description="Klik gambar untuk zoom, geser, dan putar. Klik ikon mata pada file untuk pratinjau.">
                <div class="grid gap-6 lg:grid-cols-2">
                    <x-sk::gallery :images="collect(range(1, 6))->map(fn ($i) => ['src' => '/samples/foto-'.$i.'.jpg', 'alt' => 'Contoh gambar '.$i])->all()" />
                    <div class="grid gap-2">
                        <x-sk::file url="/samples/laporan.pdf" name="laporan-bulanan.pdf" size="2 KB" meta="3 halaman" />
                        <x-sk::file url="/samples/foto-3.jpg" name="foto-lapangan.jpg" size="50 KB" />
                        <x-sk::file url="/samples/rekap.xlsx" name="rekap-pelanggan.xlsx" size="16 B" meta="Pratinjau Office butuh LibreOffice" />
                    </div>
                </div>
            </x-sk::card>
        </section>

        <x-sk::card title="Empty state">
            <x-sk::empty title="Belum ada pengaduan" description="Pengaduan pelanggan yang masuk akan tampil di sini.">
                <x-sk::button variant="primary" size="sm" icon="plus">Buat pengaduan</x-sk::button>
            </x-sk::empty>
        </x-sk::card>
    </div>

    <x-sk::modal id="modal-demo" title="Detail pegawai" description="Informasi singkat.">
        <p class="text-sm" style="color:var(--sk-muted)">Modal memakai elemen &lt;dialog&gt; bawaan browser: fokus terkunci, ESC dan klik backdrop menutup modal.</p>
        <x-slot:footer><x-sk::button data-sk-modal-close>Tutup</x-sk::button></x-slot:footer>
    </x-sk::modal>

    <x-sk::modal id="modal-form" title="Tambah pegawai" size="lg" static>
        <div class="sk-form-grid" style="--cols:2">
            <x-sk::input label="Nama" name="m_name" />
            <x-sk::select label="Departemen" name="m_dept" searchable :options="$departments" placeholder="Pilih…" />
            <x-sk::datepicker label="Tanggal lahir" name="m_dob" />
            <x-sk::select label="Atasan" name="m_mgr" :url="route('api.employees.select')" placeholder="Cari…" />
        </div>
        <x-slot:footer>
            <x-sk::button data-sk-modal-close>Batal</x-sk::button>
            <x-sk::button variant="primary" x-data x-on:click="$el.closest('dialog').close(); SK.toast.success('Pegawai ditambahkan')">Simpan</x-sk::button>
        </x-slot:footer>
    </x-sk::modal>
</x-layouts.demo>
