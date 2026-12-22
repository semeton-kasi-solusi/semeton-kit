<?php

return [
    /*
    | Lokasi aset hasil `php artisan vendor:publish --tag=semeton-kit-assets`.
    */
    'asset_path' => 'vendor/semeton-kit',

    /*
    | Sertakan Alpine.js cadangan dari Semeton Kit?
    | true (default) aman untuk semua kasus: bila Alpine sudah ada (Livewire 3/4), file ini tidak berbuat apa-apa.
    | Set false bila app Anda sudah memuat Alpine sendiri lewat Vite.
    */
    'alpine' => true,

    /*
    | Atribut <html> yang disarankan: data-accent="petrol|navy|cobalt|plum|maroon|clay|olive|graphite",
    | data-button="squircle|squircle-outline|pill|pill-outline",
    | data-input="line|pill", class="dark" / data-theme="auto".
    | Posisi toast: bottom-right | top-right | top-center | bottom-center
    */
    'toast_position' => 'bottom-right',

    /*
    | Pratinjau dokumen lewat route bertanda tangan (signed URL).
    | Office (doc/xls/ppt) dikonversi ke PDF memakai LibreOffice bila `office.enabled` = true.
    */
    'preview' => [
        'enabled' => true,
        'route' => '_sk/preview',
        'middleware' => ['web', 'signed'],
        'ttl' => 30, // menit
        'office' => [
            'enabled' => env('SEMETON_KIT_OFFICE_PREVIEW', false),
            'binary' => env('SEMETON_KIT_SOFFICE', 'soffice'),
            'timeout' => 60,
            'cache_path' => null, // default: storage_path('app/semeton-kit/previews')
        ],
    ],
];
