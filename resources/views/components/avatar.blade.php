@props(['src' => null, 'name' => null, 'size' => null, 'square' => false])
@php $initials = collect(preg_split('/\s+/', trim((string) $name)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode(''); @endphp
<span {{ $attributes->class(['sk-avatar', "sk-avatar-{$size}" => $size, 'sk-avatar-square' => $square]) }} @if($name) title="{{ $name }}" @endif>
    @if ($src)<img src="{{ $src }}" alt="{{ $name }}" loading="lazy">@else{{ $initials ?: '?' }}@endif
</span>
