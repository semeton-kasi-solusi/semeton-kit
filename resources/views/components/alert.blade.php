@props(['variant' => 'info', 'title' => null, 'dismissible' => false, 'icon' => null])
<div {{ $attributes->class(['sk-alert', "sk-alert-{$variant}"]) }} role="{{ $variant === 'danger' ? 'alert' : 'status' }}"
     @if($dismissible) x-data="{ show: true }" x-show="show" x-transition.opacity.duration.150ms @endif>
    <x-sk::icon :name="$icon ?? $variant" class="sk-alert-icon" />
    <div class="sk-alert-content">
        @if ($title)<div class="sk-alert-title">{{ $title }}</div>@endif
        @if (trim($slot) !== '')<div class="sk-alert-body">{{ $slot }}</div>@endif
    </div>
    @if ($dismissible)
        <button type="button" class="sk-alert-close" x-on:click="show = false" aria-label="Tutup"><x-sk::icon name="x" style="width:.875rem;height:.875rem" /></button>
    @endif
</div>
