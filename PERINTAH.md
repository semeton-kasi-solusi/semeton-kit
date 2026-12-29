# Daftar perintah Semeton Kit

Semua perintah dijalankan dari root project Laravel, kecuali bagian [Mengembangkan package](#mengembangkan-package). Penjelasan lengkap ada di [README](README.md).

## Pasang baru

```bash
composer config repositories.semeton-kit vcs git@github.com:semeton-kasi-solusi/semeton-kit.git
composer require "semeton/kit:^0.3"
php artisan semeton-kit:install
```

Repositori ini privat, jadi akun Git Anda harus punya akses. Bila tidak memakai SSH, ganti URL-nya dengan `https://github.com/semeton-kasi-solusi/semeton-kit.git`.

Setelah itu, tambahkan `@skStyles`, `@skScripts`, dan `<x-sk::toaster />` ke layout. Lihat [README bagian Layout](README.md#2-layout).

## Perbarui (sudah memasang sebelumnya)

```bash
composer update semeton/kit
php artisan semeton-kit:install
```

Bila `composer.json` masih memakai `^0.2` atau `dev-main`, pindah ke versi 0.3 dengan:

```bash
composer require "semeton/kit:^0.3"
php artisan semeton-kit:install
```

Kode, config, dan view yang sudah dipublikasikan tidak diubah.

## Perintah artisan

| Perintah | Fungsi |
|---|---|
| `php artisan semeton-kit:install` | Publikasikan aset dan pasang panduan AI agent. Aman dijalankan berulang. |
| `php artisan vendor:publish --tag=semeton-kit-assets --force` | Publikasikan aset saja ke `public/vendor/semeton-kit`, tanpa panduan AI. |
| `php artisan vendor:publish --tag=semeton-kit-config` | Salin config ke `config/semeton-kit.php`. |
| `php artisan vendor:publish --tag=semeton-kit-views` | Salin view komponen ke `resources/views/vendor/sk` untuk diubah. Hapus file yang tidak diubah. |

## AI agent

`php artisan semeton-kit:install` sudah memasang panduannya. Commit perubahan `AGENTS.md` dan `CLAUDE.md` agar berlaku untuk seluruh tim.

Bila project memakai Laravel Boost, panduan yang sama bisa dipasang sebagai skill:

```bash
composer require laravel/boost --dev
php artisan boost:install
```

Pilih `semeton/kit` saat ditawari. Setelah kit diperbarui, jalankan:

```bash
php artisan boost:update
```

## Mengembangkan package

Memakai package dari folder lokal di sebuah app (dijalankan dari root app):

```bash
composer config repositories.semeton-kit '{"type":"path","url":"../semeton-kit","options":{"symlink":true}}'
composer require "semeton/kit:@dev"
php artisan semeton-kit:install
```

Perintah berikut dijalankan dari root repositori ini.

Build CSS dan JS ke `dist/` (hasilnya di-commit):

```bash
npm install
npm run build
```

Test:

```bash
composer install
composer test
```

Demo:

```bash
cd demo
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan vendor:publish --tag=semeton-kit-assets --force
php artisan serve
```
