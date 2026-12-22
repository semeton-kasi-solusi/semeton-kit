<x-layouts.demo :title="$title" :breadcrumb="[['label' => 'Komponen', 'href' => route('demo.components')], ['label' => $title]]">
    <x-sk::page-header :title="$title" :description="$description" />
    <div class="grid gap-4">
        @include('demo.components.'.$page)
    </div>
</x-layouts.demo>
