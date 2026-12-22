<x-sk::card>
    <div class="grid gap-3" style="grid-template-columns:repeat(auto-fill,minmax(8rem,1fr))">
        @foreach ($icons as $icon)
            <div class="flex items-center gap-2"><x-sk::icon :name="$icon" style="width:1.25rem;height:1.25rem;flex-shrink:0" /> <x-sk::text as="span" size="sm" tone="muted">{{ $icon }}</x-sk::text></div>
        @endforeach
    </div>
</x-sk::card>
