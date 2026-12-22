{{-- <x-sk::link href="/x">Tautan</x-sk::link>   external: buka tab baru + ikon --}}
@props(['href' => '#', 'external' => false])
<a href="{{ $href }}" {{ $attributes->class(['sk-link']) }} @if($external) target="_blank" rel="noopener noreferrer" @endif>{{ $slot }}@if($external)<x-sk::icon name="external" /><span class="sr-only"> (tab baru)</span>@endif</a>
