# Semeton Kit

Komponen UI untuk Laravel (Blade & Livewire) dengan satu tema yang **compact, minimalis, dan modern**, dibangun di atas Tailwind CSS v4 + Alpine.js.

- Satu sumber token tema (warna, radius, kepadatan) dengan palet lembut (muted), mode gelap, dan 6 pilihan aksen.
- Bekerja di **Blade biasa** (form POST, `old()`, `$errors`) maupun **Livewire** (`wire:model`, `wire:click`, event). Yang sudah diuji: Livewire 4. Livewire 2/3 dirancang kompatibel tetapi belum diuji.
- Library berat (Tom Select, flatpickr, Viewer.js, PDF.js) dimuat **lazy**: JS dasar hanya ±27 KB.

## Isi

| Kategori | Komponen |
|---|---|
| Dasar | `button`, `card`, `badge`, `alert`, `avatar`, `icon`, `empty`, `spinner`, `skeleton` |
| Form | `input`, `textarea` (autosize, counter), `select` (native, pencarian, **serverside**, multi, tag, bertingkat), `datepicker` (tanggal, rentang, jam), `checkbox`, `switch`, `radio`, `choice-group`, `upload` (drag & drop, preview, validasi, progress Livewire) |
| Feedback | toast, dialog konfirmasi, overlay loading, tombol loading, `toaster` (flash session) |
| Navigasi | `app` (shell), `sidebar` + `nav` + `nav-item` (submenu, badge, aktif otomatis), `sidebar-user`, `topbar`, `breadcrumb`, `page-header`, `tabs` + `tab-panel` |
| Overlay | `modal` (`<dialog>`), `dropdown` + `menu-item`, `filter` ("Label: Nilai ▾") |
| Data | `datatable` (serverside JSON: search, filter, sort, paginasi), `table` + `th` + `pagination` (Blade/Livewire) |
| Media | `gallery` (image viewer: zoom, rotate), `file` (preview PDF, gambar, video, Office) |

Demo lengkap ada di folder [`demo/`](demo).

## Pemasangan

### 1. Tambahkan package

Package belum dipublikasikan ke Packagist. Pasang lewat path repository (atau VCS repository bila sudah di Git remote):

```bash
composer config repositories.semeton-kit '{"type":"path","url":"../semeton-kit","options":{"symlink":true}}'
```

```bash
composer require "semeton/kit:@dev"
```

```bash
php artisan vendor:publish --tag=semeton-kit-assets --force
```

Ulangi `vendor:publish` setiap kali package diperbarui. Tag ini juga ikut `laravel-assets`, sehingga terpublikasi otomatis bila `composer.json` app memanggil `@php artisan vendor:publish --tag=laravel-assets --force` di `post-update-cmd`.

Untuk mengubah markup komponen, publikasikan view-nya lalu sunting di `resources/views/vendor/sk/components`. Hapus file yang tidak diubah agar tetap mengikuti versi package:

```bash
php artisan vendor:publish --tag=semeton-kit-views
```

### 2. Layout

```blade
<html lang="id" data-accent="steel">   {{-- opsional: slate | steel | sage | plum | clay; class="dark" untuk mode gelap --}}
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

- Kepadatan: kontrol 36px, teks 14px, radius 6px. Pada layar sentuh, kontrol otomatis 40px.
- Palet sengaja muted (tidak jenuh): netral abu hangat; status hijau, kuning, merah, biru, dan ungu yang redup.
- Aksen bawaan lewat `data-accent`: `slate`, `steel` (biru baja), `sage`, `plum`, `clay` (terakota). Tanpa atribut = netral.
- Ubah `--sk-primary` dan kawan-kawannya untuk warna brand sendiri.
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
