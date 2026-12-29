---
name: semeton-kit
description: Membangun atau mengubah UI Laravel (Blade dan Livewire) dengan komponen Semeton Kit <x-sk::*>. Pakai saat membuat halaman, form, tabel, modal, navigasi, toast, dialog konfirmasi, upload, editor, atau tema.
---

# Semeton Kit

Semua path di bawah dihitung dari root project.

## Cara mencari detail

1. Pilih komponen dari daftar di bawah.
2. Baca `vendor/semeton/kit/resources/views/components/<nama>.blade.php`. Bagian atas file berisi contoh dan `@props` (props, nilai bawaan, varian). Slot terlihat di markup-nya.
3. Untuk contoh lengkap (form, tabel serverside, Livewire, shell aplikasi, tema, API JavaScript), baca `vendor/semeton/kit/README.md`.

Folder `vendor` sering diabaikan oleh alat pencarian, jadi buka file lewat path langsung. Bila ada `resources/views/vendor/sk/components/<nama>.blade.php`, file itu yang dipakai, bukan versi package.

## Daftar komponen

Semua dipanggil dengan awalan `x-sk::`, misalnya `<x-sk::button>`.

| Kebutuhan | Komponen |
|---|---|
| Tombol dan ikon | `button`, `icon` |
| Kotak konten, KPI | `card`, `stat` |
| Label status, pesan di halaman | `badge`, `alert` |
| Foto atau inisial orang | `avatar` |
| Data kosong, sedang memuat | `empty`, `spinner`, `skeleton` |
| Teks | `heading`, `text`, `link`, `prose` (HTML artikel atau hasil editor) |
| Daftar | `list` + `list-item`, `description-list` + `description-item` (label: nilai) |
| Isian teks dan angka | `input`, `textarea`, `number`, `editor` (teks berformat) |
| Pilihan | `select` (native, pencarian, serverside, multi, bertingkat), `checkbox`, `switch`, `radio`, `choice-group` (grup dari array) |
| Tanggal dan jam | `datepicker` (tunggal, rentang, multi, jam) |
| Unggah file | `upload` |
| Pembungkus label, hint, dan error untuk kontrol buatan sendiri | `field` |
| Tabel dengan data JSON dari endpoint | `datatable` |
| Tabel dari controller atau Livewire | `table`, `th`, `pagination`, `filter` |
| Dialog dan menu | `modal`, `dropdown` + `menu-item` + `menu-separator` |
| Kerangka aplikasi | `app`, `sidebar`, `sidebar-user`, `nav`, `nav-item`, `topbar`, `breadcrumb`, `page-header` |
| Tab | `tabs`, `tab-panel` |
| Gambar dan dokumen | `gallery`, `file` (pratinjau PDF, gambar, video, Office) |
| Toast dari flash session | `toaster` (sekali di layout) |

## Nama ikon

Hanya nama berikut yang ada. Nama lain tidak memunculkan error, tetapi tampil sebagai ikon `info`.

`search`, `plus`, `pencil`, `trash`, `eye`, `download`, `upload`, `x`, `check`, `minus`, `chevron-up`, `chevron-down`, `chevron-right`, `chevrons-up-down`, `more`, `more-vertical`, `filter`, `calendar`, `clock`, `file`, `image`, `user`, `users`, `mail`, `lock`, `info`, `success`, `warning`, `danger`, `settings`, `refresh`, `arrow-left`, `arrow-right`, `external`, `copy`, `inbox`, `sun`, `moon`, `log-out`, `table`, `layout`, `layers`, `bell`, `chart`, `trending-up`, `trending-down`, `help`, `menu`, `zap`, `compass`, `bold`, `italic`, `underline`, `strikethrough`, `list`, `list-ordered`, `quote`, `link`, `undo`, `redo`, `eraser`, `home`

## Aturan pakai

**Layout.** Halaman butuh `@skStyles` di `<head>`, lalu `@skScripts` dan `<x-sk::toaster />` sebelum `</body>`, serta `<meta name="csrf-token">`. Periksa layout yang ada sebelum menambahkannya lagi.

**CSS.** `@skStyles` memuat CSS jadi yang hanya berisi sebagian utilitas Tailwind: layout, jarak, ukuran teks, dan warna token (`bg-surface`, `text-muted`, `border-border`, `bg-primary`). Kelas seperti `text-red-500`, `gap-7`, atau `w-[320px]` tidak berefek, kecuali app punya build Tailwind sendiri. Jangan campur dengan Bootstrap dalam satu halaman.

**Warna.** Pakai `variant`, `tone`, atau token `var(--sk-*)`, bukan kode warna. Dengan begitu palet dan mode gelap tetap bekerja.

**Form.**
- Beri `name="x"` untuk form biasa atau `wire:model="x"` untuk Livewire. Label, `old()`, dan pesan `$errors` sudah diurus komponen, jadi jangan menambah `@error` sendiri.
- Susun kolom dengan `<div class="sk-form-grid" style="--cols:2">`.
- `data-sk-loading` pada `<form>` menampilkan status loading saat dikirim.
- `select` dengan `:url` butuh `:selected="[$id => $label]"` agar nilai awal tampil.
- `max-size` pada `upload` memakai satuan KB. Validasi di server tetap wajib.

**Tabel.**
- Endpoint `datatable` memakai `Semeton\Kit\DataTable::of($query)->...->toResponse($request)`, dan endpoint `select` memakai `->toSelect($request, 'name')`.
- Kolom yang boleh diurutkan dan difilter harus didaftarkan lewat `sortable()` dan `filterable()`.
- Komponen Livewire memakai trait `Semeton\Kit\Livewire\WithDataTable` bersama `WithPagination`.
- Di slot `actions` milik `datatable`, data baris tersedia sebagai variabel Alpine `row`, bukan variabel Blade.

**HTML dari pengguna.** Bersihkan dengan `Semeton\Kit\Support\Html::clean()` sebelum disimpan, lalu tampilkan dengan `<x-sk::prose :html="$isi" />`. Isi slot `prose` tidak dibersihkan.

**File privat.** Pakai `Semeton\Kit\SemetonKit::previewUrl($path, $disk)`.

**Aksesibilitas.** Tombol `square` (hanya ikon) wajib punya `aria-label`. `card` dan `list-item` dengan `href` wajib punya `title`.

## Toast, konfirmasi, dan modal

| Kebutuhan | Cara |
|---|---|
| Toast sesudah redirect | `->with('success', '...')` atau `SemetonKit::flash('success', '...')` |
| Toast dari Livewire 3/4 | `$this->dispatch('sk-toast', type: 'success', message: '...')` |
| Toast dari JavaScript | `SK.toast.success('...')` |
| Konfirmasi tanpa JavaScript | `data-sk-confirm="Hapus data?"` pada tombol, tautan, atau form |
| Tautan yang mengirim DELETE | `data-sk-confirm="..." data-sk-method="DELETE"` |
| Membuka modal | `data-sk-modal-open="id"`, `SK.modal.open('id')`, atau `$this->dispatch('sk-modal-open', id: 'id')` |

Jangan memakai `alert()` atau `confirm()` bawaan browser.

## Mengubah tampilan komponen

Urutannya: props dan varian, lalu token tema (`vendor/semeton/kit/resources/css/tokens.css`), baru override view. Untuk override, jalankan `php artisan vendor:publish --tag=semeton-kit-views`, sunting file yang perlu di `resources/views/vendor/sk/components`, dan hapus sisanya agar tetap mengikuti versi package.
