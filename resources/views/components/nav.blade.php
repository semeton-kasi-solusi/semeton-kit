{{-- Grup menu sidebar dengan label opsional. --}}
@props(['label' => null])
<nav {{ $attributes->class(['sk-nav']) }} @if($label) aria-label="{{ $label }}" @endif>
    @if ($label)<span class="sk-nav-label">{{ $label }}</span>@endif
    {{ $slot }}
</nav>
