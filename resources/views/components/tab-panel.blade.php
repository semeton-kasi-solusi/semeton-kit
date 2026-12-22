@props(['name'])
<div {{ $attributes->class(['sk-tabs-panel']) }} role="tabpanel" data-tab-panel="{{ $name }}" x-show="active === @js($name)" x-cloak tabindex="0"
    x-bind:id="$el.closest('[data-sk-tabs-uid]').dataset.skTabsUid + '-' + @js($name) + '-panel'"
    x-bind:aria-labelledby="$el.closest('[data-sk-tabs-uid]').dataset.skTabsUid + '-' + @js($name)">
    {{ $slot }}
</div>
