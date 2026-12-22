@props(['title', 'description' => null])
<div {{ $attributes->class(['sk-page-header']) }}>
    <div style="min-width:0">
        <h1 class="sk-page-title">{{ $title }}</h1>
        @if ($description)<p class="sk-page-desc">{{ $description }}</p>@endif
        {{ $slot }}
    </div>
    @isset($actions)<div class="sk-page-actions">{{ $actions }}</div>@endisset
</div>
