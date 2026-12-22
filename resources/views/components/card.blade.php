{{--
  Card.
   - Varian      : <x-sk::card variant="soft|outline|elevated|primary|secondary|success|warning|danger|info" title="...">
   - Ikon        : <x-sk::card icon="users" title="Pegawai" description="...">
   - Gambar      : <x-sk::card image="/foto.jpg" image-alt="..." title="...">
   - Bisa diklik : <x-sk::card :href="route('x')" title="..."> (seluruh card; butuh title. Tombol di dalamnya tetap bisa diklik)
   - Lipat       : <x-sk::card collapsible title="..."> (tertutup di awal: :open="false")
--}}
@props(['title' => null, 'description' => null, 'flush' => false, 'variant' => null, 'icon' => null, 'image' => null, 'imageAlt' => '', 'href' => null, 'collapsible' => false, 'open' => true])
@php
    $hasHeader = $title || isset($header) || isset($actions) || $icon;
    $collapsible = $collapsible && $hasHeader;
    $tag = $collapsible ? 'details' : 'div';
    $headTag = $collapsible ? 'summary' : 'div';
@endphp
<{{ $tag }} {{ $attributes->class(['sk-card', "sk-card-{$variant}" => $variant, 'sk-card-flush' => $flush, 'is-link' => $href && $title, 'is-collapsible' => $collapsible]) }} @if($collapsible) wire:ignore.self @if($open) open @endif @endif>
    @if ($image && ! $collapsible)<img class="sk-card-image" src="{{ $image }}" alt="{{ $imageAlt }}" loading="lazy">@endif
    @if ($hasHeader)
        <{{ $headTag }} class="sk-card-header">
            @isset($header)
                {{ $header }}
            @else
                <div class="sk-card-heading">
                    @if ($icon)<span class="sk-card-icon"><x-sk::icon :name="$icon" /></span>@endif
                    <div>
                        <div class="sk-card-title">@if ($href && $title)<a href="{{ $href }}" class="sk-card-link">{{ $title }}</a>@else{{ $title }}@endif</div>
                        @if ($description)<div class="sk-card-desc">{{ $description }}</div>@endif
                    </div>
                </div>
            @endisset
            @if (isset($actions) || $collapsible)
                <div class="sk-card-actions">{{ $actions ?? '' }}@if ($collapsible)<x-sk::icon name="chevron-down" class="sk-card-chev" />@endif</div>
            @endif
        </{{ $headTag }}>
    @endif
    @if (trim($slot) !== '')<div class="sk-card-body">{{ $slot }}</div>@endif
    @isset($footer)<div class="sk-card-footer">{{ $footer }}</div>@endisset
</{{ $tag }}>
