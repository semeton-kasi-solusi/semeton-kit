<?php

/** Halaman demo per komponen: grup => [slug => [judul, deskripsi]]. Isinya di resources/views/demo/components/{slug}.blade.php. */
return [
    'Dasar' => [
        'palette' => ['Palet warna', 'Klik palet untuk mencoba; warna di bawahnya dipakai oleh badge, alert, dan toast.'],
        'typography' => ['Typography', 'Judul, teks, tautan, dan konten panjang.'],
        'icon' => ['Ikon', 'Ikon bawaan untuk prop icon dan komponen x-sk::icon.'],
    ],
    'Tampilan' => [
        'button' => ['Tombol', 'Varian, ukuran, ikon, grup, dan status loading.'],
        'card' => ['Card', 'Statistik, varian, bisa diklik, bergambar, dan lipat.'],
        'list' => ['List', 'Daftar dengan ikon, avatar, aksi, dan nomor; serta daftar label dan nilai.'],
        'badge' => ['Badge', 'Penanda status singkat.'],
        'avatar' => ['Avatar', 'Foto atau inisial nama.'],
        'alert' => ['Alert', 'Pesan di dalam halaman.'],
        'empty' => ['Empty state', 'Tampilan saat belum ada data.'],
    ],
    'Form' => [
        'input' => ['Input', 'Teks, ikon, awalan, akhiran, ukuran, dan status.'],
        'textarea' => ['Textarea', 'Teks panjang dengan autosize dan penghitung karakter.'],
        'editor' => ['Editor teks', 'Editor ringan tanpa dependency. Coba tempel dari Word atau halaman web.'],
        'select' => ['Select', 'Native, pencarian, serverside, multi, tag, dan bertingkat.'],
        'datepicker' => ['Datepicker', 'Tanggal, rentang, dan jam.'],
        'number' => ['Number', 'Angka dengan tombol tambah dan kurang.'],
        'checkbox' => ['Checkbox', 'Bawaan, soft, card, dan chip.'],
        'radio' => ['Radio', 'Bawaan, outline, card, dan segment.'],
        'switch' => ['Switch', 'Aktif atau nonaktif.'],
        'upload' => ['Upload', 'Tarik file, pratinjau, dan validasi.'],
        'form' => ['Form lengkap', 'Semua isian dalam satu form. Kirim kosong untuk melihat validasi.'],
    ],
    'Interaksi' => [
        'toast' => ['Toast', 'Dipanggil lewat SK.toast atau event Livewire.'],
        'confirm' => ['Konfirmasi', 'Dipanggil lewat SK.confirm atau atribut data-sk-confirm.'],
        'loading' => ['Loading', 'Overlay, tombol, spinner, dan skeleton.'],
        'modal' => ['Modal', 'Memakai elemen dialog bawaan browser.'],
        'dropdown' => ['Dropdown & filter', 'Menu aksi dan tombol filter.'],
        'viewer' => ['Image & document viewer', 'Klik gambar untuk zoom, geser, dan putar. Klik ikon mata pada file untuk pratinjau.'],
    ],
];
