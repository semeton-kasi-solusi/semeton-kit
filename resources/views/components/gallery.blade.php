{{-- Galeri gambar dengan image viewer (zoom, rotate, geser). images: [['src' => , 'full' => , 'alt' => ]] atau ['url', ...] --}}
@props(['images' => [], 'thumb' => '6rem'])
@php $imgs = collect($images)->map(fn ($i) => is_string($i) ? ['src' => $i] : $i)->values(); @endphp
<div {{ $attributes->class(['sk-gallery']) }} style="--thumb: {{ $thumb }}" x-data="skGallery(@js(['images' => $imgs]))">
    @foreach ($imgs as $i => $img)
        <button type="button" class="sk-gallery-item" x-on:click="open({{ $i }})" aria-label="Lihat {{ $img['alt'] ?? 'gambar '.($i + 1) }}">
            <img src="{{ $img['thumb'] ?? $img['src'] }}" alt="{{ $img['alt'] ?? '' }}" loading="lazy">
        </button>
    @endforeach
    {{ $slot }}
</div>
