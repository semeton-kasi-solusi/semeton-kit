# Semeton Kit

Komponen UI untuk Laravel (Blade & Livewire) dengan satu tema yang **compact, minimalis, dan modern**, dibangun di atas Tailwind CSS v4 + Alpine.js.

- Satu sumber token tema (warna, radius, kepadatan) lengkap, mode gelap, 8 palet, dan 4 gaya tombol.
- Bekerja di **Blade biasa** (form POST, `old()`, `$errors`) maupun **Livewire** (`wire:model`, `wire:click`, event). Yang sudah diuji: Livewire 4. Livewire 2/3 dirancang kompatibel tetapi belum diuji.
- Library berat (Tom Select, flatpickr, Viewer.js, PDF.js) dimuat **lazy**: JS dasar hanya ±27 KB.

## Isi

| Kategori | Komponen |
|---|---|
| Dasar | `button`, `card` (varian, ikon, gambar, klik, lipat), `stat` (KPI), `badge`, `alert`, `avatar`, `icon`, `empty`, `spinner`, `skeleton` |
| Teks | `heading`, `text`, `link`, `prose` (konten artikel / hasil editor) |
| Daftar | `list` + `list-item`, `description-list` + `description-item` (label: nilai) |
| Form | `input`, `textarea` (autosize, counter), `select` (native, pencarian, **serverside**, multi, tag, bertingkat), `datepicker` (tanggal, rentang, jam), `number`, `editor`, `checkbox`, `switch`, `radio`, `choice-group`, `upload` (drag & drop, preview, validasi, progress Livewire) |
| Feedback | toast, dialog konfirmasi, overlay loading, tombol loading, `toaster` (flash session) |
| Navigasi | `app` (shell), `sidebar` + `nav` + `nav-item` (submenu, badge, aktif otomatis), `sidebar-user`, `topbar`, `breadcrumb`, `page-header`, `tabs` + `tab-panel` |
| Overlay | `modal` (`<dialog>`), `dropdown` + `menu-item`, `filter` ("Label: Nilai ▾") |
| Data | `datatable` (serverside JSON: search, filter, sort, paginasi), `table` + `th` + `pagination` (Blade/Livewire) |
| Media | `gallery` (image viewer: zoom, rotate), `file` (preview PDF, gambar, video, Office) |

Demo lengkap ada di folder [`demo/`](demo). Daftar semua perintah ada di [`PERINTAH.md`](PERINTAH.md).

## Pemasangan

### 1. Tambahkan package

Package belum dipublikasikan ke Packagist, jadi daftarkan repositorinya dulu:

```bash
composer config repositories.semeton-kit vcs git@github.com:semeton-kasi-solusi/semeton-kit.git
```

```bash
composer require "semeton/kit:^0.3"
```

```bash
php artisan semeton-kit:install
```

Perintah terakhir mempublikasikan aset dan memasang [panduan untuk AI agent](#ai-agent). Aman dijalankan berulang.

Untuk mengembangkan package bersama app di mesin yang sama, pakai path repository dan `composer require "semeton/kit:@dev"`:

```bash
composer config repositories.semeton-kit '{"type":"path","url":"../semeton-kit","options":{"symlink":true}}'
```

### 2. Layout

```blade
<html lang="id" data-accent="petrol" data-button="squircle">   {{-- keduanya opsional, lihat bagian Tema; class="dark" untuk mode gelap --}}
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @skStyles
</head>
<body>
    ...
    @skScripts
    <x-sk::toaster />
</body>
```

`@skScripts` memuat `semeton-kit.js` dan Alpine cadangan. Alpine cadangan tidak berbuat apa-apa bila Alpine sudah ada (Livewire 3/4 membawanya sendiri), sehingga aman dipakai di semua jenis halaman. Jika app Anda sudah memuat Alpine lewat Vite, set `'alpine' => false` di config.

### App yang sudah memakai Tailwind v4 (opsional, belum diuji)

Agar utilitas Tailwind app memakai token yang sama, impor CSS sumbernya **menggantikan** baris `@import "tailwindcss"` (file ini sudah mengimpor Tailwind). Lalu ganti `@skStyles` dengan `@vite('resources/css/app.css')`:

```css
/* resources/css/app.css */
@import "../../vendor/semeton/kit/resources/css/semeton-kit.css";
@source "../views";
```

Jalankan juga `npm i tom-select flatpickr viewerjs` di app agar `@import` CSS pihak ketiga dapat di-resolve. JS tetap dari `@skScripts`.

> **Catatan untuk halaman Bootstrap lama:** `semeton-kit.css` membawa preflight (reset) Tailwind. Jangan dicampur di halaman yang masih memakai Bootstrap. Pakai untuk halaman baru atau yang sudah dimigrasi.

## Memperbarui dari versi sebelumnya

```bash
composer update semeton/kit
```

```bash
php artisan semeton-kit:install
```

`composer update` hanya menaikkan versi dalam batas yang tertulis di `composer.json`. Untuk pindah dari `^0.2` atau `dev-main` ke versi 0.3, ganti perintah pertama dengan:

```bash
composer require "semeton/kit:^0.3"
```

Perubahan tiap versi ada di [catatan rilis](https://github.com/semeton-kasi-solusi/semeton-kit/releases).

Kode, config, dan view yang sudah dipublikasikan tidak diubah. Aset juga ikut tag `laravel-assets`, sehingga terpublikasi otomatis bila `composer.json` app memanggil `@php artisan vendor:publish --tag=laravel-assets --force` di `post-update-cmd` (bawaan Laravel). Pada app seperti itu, `semeton-kit:install` cukup dijalankan sekali.

## Override view

Untuk mengubah markup komponen, publikasikan view-nya lalu sunting di `resources/views/vendor/sk/components`. Hapus file yang tidak diubah agar tetap mengikuti versi package:

```bash
php artisan vendor:publish --tag=semeton-kit-views
```

## AI agent

`php artisan semeton-kit:install` menambahkan blok pendek `<semeton-kit-guidelines>` ke `AGENTS.md` (dibuat bila belum ada), serta ke `CLAUDE.md`, `GEMINI.md`, dan `.github/copilot-instructions.md` bila file itu sudah ada. Isi lain di file tersebut tidak diubah. Commit hasilnya agar berlaku untuk seluruh tim.

Blok itu mengarahkan agent ke [`SKILL.md`](resources/boost/skills/semeton-kit/SKILL.md) di dalam `vendor`, yang berisi daftar komponen, nama ikon, dan aturan pakai. Karena dibaca langsung dari `vendor`, isinya selalu sesuai versi yang terpasang.

Laravel Boost tidak wajib. Bila app memakainya, pilih `semeton/kit` saat `php artisan boost:install` (atau `boost:update`) untuk memasang panduan yang sama sebagai skill.

## Contoh pemakaian

### Form

```blade
<form method="POST" action="..." data-sk-loading>
    @csrf
    <div class="sk-form-grid" style="--cols:2">
        <x-sk::input label="Nama" name="name" required />
        <x-sk::input label="Email" name="email" type="email" icon="mail" hint="Untuk notifikasi" />
        <x-sk::select label="Departemen" name="department_id" :options="$departments" placeholder="Pilih…" searchable />
        <x-sk::select label="Atasan" name="manager_id" :url="route('api.employees.select')" :selected="[$emp->manager_id => $emp->manager?->name]" clearable />
        <x-sk::datepicker label="Tanggal masuk" name="joined_at" />
        <x-sk::datepicker label="Periode" name="period" mode="range" />
    </div>
    <x-sk::textarea label="Catatan" name="notes" maxlength="200" autosize />
    <x-sk::switch name="active" label="Aktif" checked />
    <x-sk::upload label="Lampiran" name="files" multiple accept=".pdf,image/*" :max-size="2048" />
    <x-sk::button type="submit" variant="primary">Simpan</x-sk::button>
</form>
```

Semua komponen form otomatis membaca `old()` dan `$errors`. Dengan Livewire, cukup ganti `name="x"` menjadi `wire:model="x"`.

Select (Tom Select), datepicker, dan upload dibungkus `wire:ignore`. Di Livewire 3/4, perubahan nilai dari server (reset form, isi awal saat edit) tetap disinkronkan ke kontrol lewat `$wire.$watch`. Untuk select serverside, isi awal butuh `:selected="[id => label]"` agar labelnya tampil. Di Livewire 2 sinkronisasi ini tidak ada: beri `wire:key` baru pada field untuk memaksa inisialisasi ulang.

### Pilihan dan angka

```blade
{{-- checkbox: bawaan | soft | card | chip --}}
<x-sk::checkbox name="agree" label="Setuju" variant="soft" />

{{-- radio: bawaan | outline | card | chip | segment --}}
<x-sk::choice-group label="Periode" name="period" variant="segment" :options="['d' => 'Harian', 'w' => 'Mingguan']" />
<x-sk::choice-group label="Status" name="status" variant="card" :options="[
    'tetap' => ['label' => 'Tetap', 'description' => 'Tanpa batas waktu'],
    'magang' => ['label' => 'Magang', 'disabled' => true],
]" />

{{-- number: bawaan (panah) | sides | round | plain --}}
<x-sk::number label="Jumlah cuti" name="days" min="0" max="30" suffix="hari" />
<x-sk::number label="Peserta" name="people" min="1" variant="sides" />
```

### Editor teks

Editor ringan tanpa dependency: tebal, miring, garis bawah, coret, judul, daftar, kutipan, tautan, dan undo/redo. Hasil tempel dari Word, Google Docs, atau web dirapikan. Belum ada unggah gambar, tabel, atau kolaborasi; untuk itu pakai TipTap atau TinyMCE. Konten yang dibuka di editor juga hanya menyimpan format di atas, jadi tabel dan gambar dari konten lama akan hilang.

```blade
<x-sk::editor label="Isi pengumuman" name="body" :value="$post->body" placeholder="Tulis di sini…" required />
<x-sk::editor label="Catatan" wire:model="notes" min-height="6rem" :toolbar="['bold', 'italic', '|', 'ul', 'link']" />
```

Nilai yang dikirim berupa HTML dan bisa dipalsukan, jadi selalu bersihkan di server:

```php
use Semeton\Kit\Support\Html;

$post->body = Html::clean($request->input('body'));   // hanya tag dan tautan yang diizinkan
$ringkasan = Str::limit(Html::text($post->body), 120); // teks polos
```

```blade
<x-sk::prose :html="$post->body" />   {{-- dibersihkan lagi saat ditampilkan --}}
```

### Select serverside dan bertingkat

```blade
<x-sk::select name="province_id" :options="$provinces" />
<x-sk::select name="city_id" :url="route('api.cities')" depends-on="province_id" depends-param="filter[province_id]" />
```

```php
// Endpoint: { data: [{id, text, description?}], meta: {page, has_more} }
public function cities(Request $request)
{
    return DataTable::of(City::query())
        ->searchable(['name'])
        ->filterable(['province_id'])
        ->defaultSort('name')
        ->toSelect($request, 'name');
}
```

### Tabel serverside (JSON)

```blade
<x-sk::datatable :url="route('api.employees')" entity="pegawai" sync-url
    :columns="[
        ['key' => 'name', 'label' => 'Nama', 'sortable' => true, 'format' => 'user', 'sub' => 'position', 'avatar' => 'photo_url'],
        ['key' => 'status', 'label' => 'Status', 'format' => 'badge', 'badges' => ['active' => 'success'], 'labels' => ['active' => 'Aktif']],
        ['key' => 'salary', 'label' => 'Gaji', 'format' => 'currency', 'align' => 'num'],
    ]"
    :filters="[['key' => 'status', 'label' => 'Status', 'options' => ['active' => 'Aktif', 'intern' => 'Magang']]]">
    <x-slot:actions>
        <x-sk::dropdown align="end">
            <x-slot:trigger><x-sk::button size="sm" square icon="more" aria-label="Aksi" /></x-slot:trigger>
            <x-sk::menu-item icon="pencil" x-on:click="location.href = '/employees/' + row.id + '/edit'">Ubah</x-sk::menu-item>
        </x-sk::dropdown>
    </x-slot:actions>
</x-sk::datatable>
```

```php
public function employees(Request $request)
{
    return DataTable::of(Employee::query()->with('department'))
        ->searchable(['name', 'email', 'department.name'])      // relasi didukung
        ->sortable(['name', 'status', 'salary'])                  // WAJIB whitelist
        ->filterable(['status', 'year' => fn ($q, $v) => $q->whereYear('joined_at', $v)])
        ->defaultSort('name')
        ->toResponse($request, fn ($e) => ['id' => $e->id, 'name' => $e->name, /* ... */]);
}
```

Format kolom: `text`, `user`, `stack`, `badge`, `boolean`, `number`, `currency`, `date`, `datetime`, `link`. Untuk sel kustom, gunakan slot `row` yang berisi `<td x-text="row.xxx"></td>`. Muat ulang tabel dengan `window.dispatchEvent(new CustomEvent('sk-table-reload', { detail: { id: 'employees' } }))`.

### Tabel di Livewire

```php
use Livewire\WithPagination;
use Semeton\Kit\DataTable;
use Semeton\Kit\Livewire\WithDataTable;

class Employees extends Component
{
    use WithPagination, WithDataTable;   // $search, $sort, $dir, $perPage, $filter, sortBy()

    public function render()
    {
        $rows = DataTable::of(Employee::query())->searchable([...])->sortable([...])->filterable([...])
            ->apply($this->tableParams())->paginate($this->perPage);

        return view('livewire.employees', compact('rows'));
    }
}
```

```blade
<input class="sk-input" wire:model.live.debounce.300ms="search">
<x-sk::filter label="Status" wire:model.live="filter.status" :value="$filter['status'] ?? ''" :options="[...]" />
<x-sk::table loading>
    <x-slot:head>
        <x-sk::th sort="name" :current="$sort" :dir="$dir" wire:click="sortBy('name')">Nama</x-sk::th>
    </x-slot:head>
    @foreach ($rows as $r) <tr wire:key="r-{{ $r->id }}">...</tr> @endforeach
</x-sk::table>
<x-sk::pagination :paginator="$rows" livewire :per-page-options="[10, 25, 50]" />
```

### Card dan statistik

```blade
<x-sk::card title="Pegawai" description="248 aktif" icon="users" />
<x-sk::card variant="soft" title="Catatan">...</x-sk::card>   {{-- soft | outline | elevated | primary | secondary | success | warning | danger | info --}}
<x-sk::card :image="$berita->foto" image-alt="Kegiatan" :href="route('berita.show', $berita)" :title="$berita->judul">...</x-sk::card>
<x-sk::card collapsible :open="false" title="Filter lanjutan">...</x-sk::card>

<x-sk::stat label="Pegawai aktif" value="248" icon="users" delta="12%" trend="up" hint="dari bulan lalu" />
<x-sk::stat label="Keluhan" value="18" icon="warning" variant="danger" delta="4%" trend="up" inverse />   {{-- inverse: naik = buruk --}}
```

`href` membuat seluruh card bisa diklik dan butuh `title`. Slot `actions`, `header`, dan `footer` tetap tersedia.

### Daftar

```blade
<x-sk::list variant="bordered">   {{-- kosong = garis pemisah saja | bordered | separated; ordered = bernomor --}}
    @foreach ($employees as $e)
        <x-sk::list-item :title="$e->name" :description="$e->position" :avatar="$e->name" meta="Aktif" :href="route('employees.show', $e)" />
    @endforeach
</x-sk::list>

<x-sk::description-list :cols="2" :items="['Nama' => $e->name, 'Email' => $e->email]">
    <x-sk::description-item label="Status"><x-sk::badge variant="success">Aktif</x-sk::badge></x-sk::description-item>
</x-sk::description-list>
```

### Typography

```blade
<x-sk::heading level="2" size="3">Data pegawai</x-sk::heading>   {{-- level = tag h1-h6, size = ukuran tampilan --}}
<x-sk::text size="lead">Pengantar</x-sk::text>                   {{-- size: lead | sm | xs --}}
<x-sk::text size="sm" tone="muted">Keterangan</x-sk::text>       {{-- tone: muted | subtle | primary | secondary | success | warning | danger | info --}}
<x-sk::link href="https://contoh.test" external>Situs</x-sk::link>
<x-sk::prose :html="$artikel->isi" />
```

> **Keamanan:** `:html` membersihkan HTML otomatis (lihat [Editor teks](#editor-teks)). Isi slot tidak dibersihkan, jadi jangan mencetak konten pengguna di sana dengan `{!! !!}`.

### Shell aplikasi: sidebar & navigasi

```blade
<body>
<x-sk::app>
    <x-slot:sidebar>
        <x-sk::sidebar brand="SIAPIN" :href="route('dashboard')">
            <x-sk::nav label="Utama">
                <x-sk::nav-item :href="route('dashboard')" icon="home" label="Dasbor" match="dashboard" />
                <x-sk::nav-item icon="users" label="Pegawai" badge="12" match="employees.*">
                    <x-sk::nav-item :href="route('employees.index')" label="Daftar" match="employees.index" />
                    <x-sk::nav-item :href="route('employees.create')" label="Tambah" match="employees.create" />
                </x-sk::nav-item>
            </x-sk::nav>
            <x-slot:footer>
                <x-sk::sidebar-user :name="auth()->user()->name" :sub="auth()->user()->email">
                    <x-sk::menu-item icon="log-out" danger data-sk-confirm="Keluar dari aplikasi?">Keluar</x-sk::menu-item>
                </x-sk::sidebar-user>
            </x-slot:footer>
        </x-sk::sidebar>
    </x-slot:sidebar>

    <x-slot:topbar>
        <x-sk::topbar>
            <x-sk::breadcrumb :items="[['label' => 'Pegawai', 'href' => route('employees.index')], ['label' => 'Ubah']]" />
            <x-slot:actions> ... </x-slot:actions>
        </x-sk::topbar>
    </x-slot:topbar>

    <x-sk::page-header title="Pegawai" description="248 pegawai aktif">
        <x-slot:actions><x-sk::button variant="primary" icon="plus">Tambah</x-sk::button></x-slot:actions>
    </x-sk::page-header>
    ...konten...
</x-sk::app>
@skScripts
</body>
```

- **Desktop (≥ 1024px):** sidebar 240px; tombol di topbar menciutkannya jadi ikon (56px). Statusnya diingat browser dan dipulihkan sebelum render oleh `@skStyles`, jadi tidak berkedip.
- **Mode ciut:** label tampil sebagai tooltip, badge menjadi titik, dan klik grup akan melebarkan sidebar.
- **Layar < 1024px:** sidebar menjadi drawer dengan backdrop; tertutup lewat Esc, klik backdrop, atau saat pindah halaman.
- **Item aktif:** ditentukan dari `match` (pola `routeIs`/`is`, boleh array) atau dari URL yang sama dengan `href`. Submenu memakai `<details>` bawaan dan terbuka otomatis bila anaknya aktif.
- **Toggle:** atribut `data-sk-sidebar-toggle` bisa dipasang di tombol mana saja, atau dari JS: `SK.sidebar.toggle()`, `SK.sidebar.collapse(true)`, `SK.sidebar.drawer(false)`.
- **Livewire `wire:navigate`:** jangan bungkus sidebar dengan `@persist`, karena status aktif dihitung ulang di server tiap halaman.

Tabs:

```blade
{{-- Sisi klien; hash = sinkron ke #url. variant="pills" untuk gaya segmented --}}
<x-sk::tabs :tabs="['profil' => 'Profil', 'dokumen' => ['label' => 'Dokumen', 'icon' => 'file', 'badge' => 3]]" hash>
    <x-sk::tab-panel name="profil">...</x-sk::tab-panel>
    <x-sk::tab-panel name="dokumen">...</x-sk::tab-panel>
</x-sk::tabs>

{{-- Berupa link antarhalaman --}}
<x-sk::tabs :links="[['label' => 'Profil', 'href' => route('x.profile'), 'match' => 'x.profile'], ['label' => 'Dokumen', 'href' => route('x.docs')]]" />
```

### Toast, konfirmasi, loading, modal

```js
SK.toast.success('Tersimpan');                       // success | error | warning | info
SK.toast({ type: 'error', title: 'Gagal', message: '...', duration: 0 });
if (await SK.confirm({ title: 'Hapus?', message: '...', variant: 'danger' })) { ... }
SK.loading.wrap(fetch(...), 'Memproses…');
SK.modal.open('id');  SK.preview({ url, name });  SK.viewImages([...], 0);
```

Tanpa JS:

```blade
<a href="{{ route('x.destroy', $x) }}" data-sk-confirm="Hapus data?" data-sk-method="DELETE">Hapus</a>
<form data-sk-confirm="Kirim laporan?">...</form>
<button wire:click="delete({{ $id }})" data-sk-confirm="Hapus?" data-sk-confirm-variant="danger">Hapus</button>
<button data-sk-modal-open="form-x">Buka</button>
```

Dari server:

```php
SemetonKit::flash('success', 'Data tersimpan');      // atau ->with('success', '...')
$this->dispatch('sk-toast', type: 'success', message: 'Tersimpan');          // Livewire 3/4
$this->dispatchBrowserEvent('sk-toast', ['type' => 'success', 'message' => '...']); // Livewire 2
$this->dispatch('sk-modal-close', id: 'form-x');
```

### File privat dan pratinjau Office

```blade
<x-sk::file :url="\Semeton\Kit\SemetonKit::previewUrl($doc->path, 'local')" :name="$doc->name" />
```

`previewUrl()` membuat signed URL yang kedaluwarsa (default 30 menit), dan path-nya terenkripsi, sehingga pengguna tidak bisa meminta file lain. Hanya PDF, gambar raster, video, dan teks yang ditampilkan inline; tipe lain dipaksa unduh (dengan header `nosniff`).

File Word, Excel, atau PowerPoint dikonversi ke PDF bila LibreOffice terpasang di server dan `SEMETON_KIT_OFFICE_PREVIEW=true`. `<x-sk::file>` otomatis membuka hasil PDF-nya bila URL berasal dari `previewUrl()`. Tanpa LibreOffice, yang tampil adalah kartu unduh. Jalur konversi ini **belum diuji** karena LibreOffice belum terpasang di mesin pengembangan.

## Tema

Semua nilai ada di [`resources/css/tokens.css`](resources/css/tokens.css):

- Kepadatan: kontrol 38px, teks 14px, radius 6px. Pada layar sentuh, kontrol otomatis 40px.
- Palet lewat `data-accent`: `petrol` (bawaan), `navy`, `cobalt`, `plum`, `maroon`, `clay`, `olive`, `graphite`. Tiap palet berisi primary, secondary, warning, info, success, danger, dan disabled untuk mode terang dan gelap. Nama lama tetap diterima: `steel` = `navy`, `sage` = `olive`, `slate` = `graphite`.
- Gaya tombol lewat `data-button`: `squircle` (bawaan), `squircle-outline`, `pill`, `pill-outline`. Pada gaya outline hanya `variant="primary"` yang berwarna pekat. Lengkungan squircle butuh browser yang mendukung `corner-shape`; di browser lain menjadi sudut bulat biasa.
- Gaya input lewat `data-input`: `line` (bawaan, bergaris tipis) atau `pill` (latar abu lembut, ujung bulat). Berlaku untuk input, textarea, select, datepicker, number, dan filter. Untuk satu isian saja: `<x-sk::input variant="pill" />` (juga `textarea`, `select`, `datepicker`).
- Sudut input, select, dan pilihan kartu: `--sk-control-radius`.
- Grup tombol: bungkus dengan `<div class="sk-btn-group">` dan beri `aria-pressed="true"` pada pilihan yang aktif.
- Font: Figtree, sudah disertakan di package (tanpa CDN). Ganti lewat `--sk-font`.
- Warna sekunder (`--sk-secondary`): `variant="secondary"` di `button`, `badge`, `card`, dan ikon `stat`; `tone="secondary"` di `text`.
- Warna brand sendiri: isi `--p-primary` dan `--p-secondary` (mode gelap: `--p-primary-dark`, `--p-secondary-dark`) di `:root`, setelah CSS kit. Warna hover, latar lembut, dan garis dihitung otomatis.
- Mode gelap: `class="dark"` atau `data-theme="dark"` di `<html>`; `data-theme="auto"` mengikuti sistem.
- Utilitas Tailwind memakai token yang sama: `bg-surface`, `text-muted`, `border-border`, `bg-primary`, dll.

## Pengembangan

```bash
npm install
```

```bash
npm run build
```

```bash
cd demo && composer install && cp .env.example .env && php artisan key:generate && touch database/database.sqlite && php artisan migrate --seed && php artisan vendor:publish --tag=semeton-kit-assets --force && php artisan serve
```

Test package (Orchestra Testbench):

```bash
composer install && composer test
```

Hasil build ada di `dist/` dan di-commit agar app pemakai tidak perlu Node. Halaman demo: `/` (komponen), `/navigation` (sidebar, tabs, breadcrumb), `/table` (tabel JSON), `/blade-table` (tabel Blade tanpa JS), `/livewire`.

## Kompatibilitas

- PHP ≥ 8.1, Laravel 10–13. Project Laravel 8/9 tidak didukung.
- Livewire opsional. **Diuji: Laravel 13 + Livewire 4.4** (demo). Test package dijalankan di Laravel 10–13. Livewire 2/3 belum diuji.
- Browser modern (ES2022, `<dialog>`, `:has()`).
- Belum diuji: pratinjau Office (butuh LibreOffice) dan impor CSS sumber ke app Tailwind v4.
