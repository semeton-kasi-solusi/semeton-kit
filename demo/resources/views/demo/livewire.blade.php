<x-layouts.demo title="Livewire" :breadcrumb="[['label' => 'Data'], ['label' => 'Tabel', 'href' => route('demo.table')], ['label' => 'Livewire']]">
    <x-sk::page-header title="Livewire" description="Komponen yang sama dipakai dengan wire:model, wire:click, dan event Livewire." />
    <livewire:employee-table />
</x-layouts.demo>
