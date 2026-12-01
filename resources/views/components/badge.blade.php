@props(['variant' => null, 'dot' => false])
<span {{ $attributes->class(['sk-badge', "sk-badge-{$variant}" => $variant, 'sk-badge-dot' => $dot]) }}>{{ $slot }}</span>
