@props(['href' => null, 'icon' => null, 'danger' => false])
@if ($href)
    <a href="{{ $href }}" role="menuitem" {{ $attributes->class(['sk-menu-item', 'is-danger' => $danger]) }}>@if($icon)<x-sk::icon :name="$icon" />@endif{{ $slot }}</a>
@else
    <button type="button" role="menuitem" {{ $attributes->class(['sk-menu-item', 'is-danger' => $danger]) }}>@if($icon)<x-sk::icon :name="$icon" />@endif{{ $slot }}</button>
@endif
