<?php

namespace Semeton\Kit;

use Illuminate\Support\Facades\URL;

class SemetonKit
{
    /** <link> CSS hasil build. */
    public static function styles(): string
    {
        // Script kecil sebelum render: pulihkan status sidebar agar tidak berkedip.
        return '<link rel="stylesheet" href="'.e(static::asset('semeton-kit.css')).'">'
            ."\n<script>try{if(localStorage.getItem('sk-sidebar')==='collapsed')document.documentElement.dataset.skSidebar='collapsed'}catch(e){}</script>";
    }

    /**
     * <script> JS hasil build (+ Alpine bila diperlukan).
     * @param  array{alpine?: bool|null}|null  $options
     */
    public static function scripts(?array $options = null): string
    {
        $alpine = $options['alpine'] ?? config('semeton-kit.alpine', true);

        $html = '<script type="module" src="'.e(static::asset('semeton-kit.js')).'"></script>';
        if ($alpine) {
            $html .= "\n".'<script type="module" src="'.e(static::asset('alpine.js')).'"></script>';
        }
        $pos = config('semeton-kit.toast_position', 'bottom-right');

        return $html."\n".'<div class="sk-toast-region" data-position="'.e($pos).'" role="region" aria-label="Notifikasi"></div>';
    }

    public static function asset(string $file): string
    {
        $rel = trim(config('semeton-kit.asset_path', 'vendor/semeton-kit'), '/').'/'.$file;
        $full = public_path($rel);

        return asset($rel).(is_file($full) ? '?v='.substr(md5((string) filemtime($full)), 0, 8) : '');
    }

    /**
     * URL pratinjau bertanda tangan untuk file di Storage (aman: path dienkripsi & URL kedaluwarsa).
     * Untuk file Office, URL ini mengembalikan PDF hasil konversi (bila diaktifkan).
     */
    public static function previewUrl(string $path, ?string $disk = null, ?int $ttlMinutes = null): string
    {
        return URL::temporarySignedRoute(
            'semeton-kit.preview',
            now()->addMinutes($ttlMinutes ?? (int) config('semeton-kit.preview.ttl', 30)),
            ['f' => encrypt(['disk' => $disk ?? config('filesystems.default'), 'path' => $path])]
        );
    }

    /** Ringkasan untuk session flash: SemetonKit::flash('success', 'Data tersimpan'). */
    public static function flash(string $type, string $message, ?string $title = null): void
    {
        $items = session()->get('sk-toast', []);
        $items[] = array_filter(['type' => $type, 'message' => $message, 'title' => $title]);
        session()->flash('sk-toast', $items);
    }
}
