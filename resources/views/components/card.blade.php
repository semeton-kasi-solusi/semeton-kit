@props(['title' => null, 'description' => null, 'flush' => false])
<div {{ $attributes->class(['sk-card', 'sk-card-flush' => $flush]) }}>
    @if ($title || isset($header) || isset($actions))
        <div class="sk-card-header">
            @isset($header)
                {{ $header }}
            @else
                <div>
                    <div class="sk-card-title">{{ $title }}</div>
                    @if ($description)<div class="sk-card-desc">{{ $description }}</div>@endif
                </div>
            @endisset
            @isset($actions)<div style="display:flex;gap:.5rem;align-items:center">{{ $actions }}</div>@endisset
        </div>
    @endif
    <div class="sk-card-body">{{ $slot }}</div>
    @isset($footer)<div class="sk-card-footer">{{ $footer }}</div>@endisset
</div>
