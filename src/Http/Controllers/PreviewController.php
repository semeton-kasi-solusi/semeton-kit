<?php

namespace Semeton\Kit\Http\Controllers;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Process\Process;

/**
 * Menyajikan file untuk pratinjau. Hanya bisa diakses lewat URL bertanda tangan dari SemetonKit::previewUrl(),
 * dan path-nya terenkripsi, sehingga pengguna tidak bisa meminta file sembarangan.
 */
class PreviewController
{
    private const INLINE = ['pdf', 'png', 'jpg', 'jpeg', 'gif', 'webp', 'avif', 'bmp', 'mp4', 'webm', 'ogg', 'mov', 'txt', 'log', 'csv'];
    private const OFFICE = ['doc', 'docx', 'odt', 'rtf', 'xls', 'xlsx', 'ods', 'csv', 'ppt', 'pptx', 'odp'];

    public function __invoke(Request $request): Response
    {
        try {
            $ref = decrypt((string) $request->query('f'));
        } catch (DecryptException) {
            abort(404);
        }
        $disk = Storage::disk($ref['disk'] ?? null);
        $path = (string) ($ref['path'] ?? '');
        abort_unless($path !== '' && $disk->exists($path), 404);

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $name = basename($path);

        if (in_array($ext, self::OFFICE, true) && config('semeton-kit.preview.office.enabled')) {
            $pdf = $this->convertOffice($disk, $path);

            return response()->file($pdf, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="'.addcslashes(pathinfo($name, PATHINFO_FILENAME), '"\\').'.pdf"',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        // Hanya tipe yang aman yang ditampilkan inline; selain itu dipaksa unduh.
        $inline = in_array($ext, self::INLINE, true);

        return $disk->response($path, $name, [
            'Content-Disposition' => ($inline ? 'inline' : 'attachment').'; filename="'.addcslashes($name, '"\\').'"',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; img-src 'self'; media-src 'self'; style-src 'unsafe-inline'; sandbox",
        ]);
    }

    private function convertOffice($disk, string $path): string
    {
        $cacheDir = config('semeton-kit.preview.office.cache_path') ?: storage_path('app/semeton-kit/previews');
        @mkdir($cacheDir, 0775, true);

        $key = sha1($path.'|'.$disk->lastModified($path).'|'.$disk->size($path));
        $pdf = $cacheDir.'/'.$key.'.pdf';
        if (is_file($pdf)) {
            return $pdf;
        }

        $work = $cacheDir.'/'.$key;
        @mkdir($work, 0775, true);
        $src = $work.'/source.'.strtolower(pathinfo($path, PATHINFO_EXTENSION));
        file_put_contents($src, $disk->readStream($path));

        $process = new Process([
            config('semeton-kit.preview.office.binary', 'soffice'),
            '--headless', '--norestore', '--convert-to', 'pdf', '--outdir', $work, $src,
        ], null, ['HOME' => $work]);
        $process->setTimeout((int) config('semeton-kit.preview.office.timeout', 60));
        $process->run();

        $out = $work.'/source.pdf';
        abort_unless($process->isSuccessful() && is_file($out), 422, 'Konversi dokumen gagal.');
        rename($out, $pdf);
        @unlink($src);
        @rmdir($work);

        return $pdf;
    }
}
