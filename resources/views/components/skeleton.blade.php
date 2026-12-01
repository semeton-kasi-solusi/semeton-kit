@props(['lines' => 1, 'width' => null, 'height' => null, 'circle' => false])
@if ($circle)
    <span {{ $attributes->class(['sk-skeleton sk-skeleton-circle']) }} style="width:{{ $width ?? '2rem' }};height:{{ $height ?? $width ?? '2rem' }}" aria-hidden="true"></span>
@else
    <div {{ $attributes->merge(['style' => 'display:flex;flex-direction:column;gap:.5rem']) }} aria-hidden="true">
        @for ($i = 0; $i < $lines; $i++)
            <span class="sk-skeleton sk-skeleton-text" style="width:{{ $lines > 1 && $i === $lines - 1 ? '60%' : ($width ?? '100%') }};{{ $height ? "height:{$height}" : '' }}"></span>
        @endfor
    </div>
@endif
