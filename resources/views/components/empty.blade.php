@props(['icon' => 'inbox', 'title' => 'Belum ada data', 'description' => null])
<div {{ $attributes->class(['sk-empty']) }}>
    <span class="sk-empty-icon"><x-sk::icon :name="$icon" /></span>
    <div class="sk-empty-title">{{ $title }}</div>
    @if ($description)<div class="sk-empty-desc">{{ $description }}</div>@endif
    @if (trim($slot) !== '')<div style="margin-top:.75rem">{{ $slot }}</div>@endif
</div>
