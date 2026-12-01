{{--
  Kartu file + tombol pratinjau (gambar, PDF, video, Office via konversi server).
  <x-sk::file :url="Storage::url($p)" name="laporan.pdf" size="1.2 MB" />
  File privat: :url="\Semeton\Kit\SemetonKit::previewUrl($path, 'local')"
--}}
@props(['url', 'name' => null, 'size' => null, 'mime' => null, 'pdf' => null, 'download' => null, 'meta' => null])
@php
    $name ??= basename(parse_url($url, PHP_URL_PATH) ?: 'file');
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    $kind = match (true) {
        $ext === 'pdf' => 'pdf',
        in_array($ext, ['doc', 'docx', 'odt', 'rtf']) => 'doc',
        in_array($ext, ['xls', 'xlsx', 'ods', 'csv']) => 'xls',
        in_array($ext, ['png', 'jpg', 'jpeg', 'gif', 'webp', 'avif', 'svg', 'bmp']) => 'img',
        default => 'other',
    };
    // URL dari SemetonKit::previewUrl() untuk file Office mengembalikan PDF bila konversi aktif.
    $previewRoute = '/'.trim((string) config('semeton-kit.preview.route'), '/');
    if ($pdf === null && (in_array($kind, ['doc', 'xls'], true) || in_array($ext, ['ppt', 'pptx', 'odp'], true))
        && config('semeton-kit.preview.office.enabled') && str_contains((string) parse_url($url, PHP_URL_PATH), $previewRoute)) {
        $pdf = $url;
    }
@endphp
<div {{ $attributes->class(['sk-file']) }}>
    <span class="sk-file-icon is-{{ $kind }}">{{ \Illuminate\Support\Str::limit($ext, 4, '') }}</span>
    <span class="sk-file-meta">
        <span class="sk-file-name" title="{{ $name }}">{{ $name }}</span>
        @if ($size || $meta)<span class="sk-file-sub">{{ collect([$size, $meta])->filter()->implode(' · ') }}</span>@endif
    </span>
    <span class="sk-file-actions">
        <button type="button" class="sk-btn sk-btn-ghost sk-btn-sm sk-btn-icon" title="Lihat" aria-label="Lihat {{ $name }}"
            data-sk-preview="{{ $url }}" data-sk-name="{{ $name }}" @if($mime) data-sk-mime="{{ $mime }}" @endif @if($pdf) data-sk-pdf="{{ $pdf }}" @endif @if($download) data-sk-download="{{ $download }}" @endif>
            <x-sk::icon name="eye" />
        </button>
        <a href="{{ $download ?? $url }}" download="{{ $name }}" class="sk-btn sk-btn-ghost sk-btn-sm sk-btn-icon" title="Unduh" aria-label="Unduh {{ $name }}"><x-sk::icon name="download" /></a>
    </span>
</div>
