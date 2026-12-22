<x-layouts.demo title="Komponen" :breadcrumb="[['label' => 'Panduan'], ['label' => 'Komponen']]">
    <x-sk::page-header title="Komponen" description="Satu tema yang compact dan minimalis untuk Laravel Blade & Livewire. Coba ganti palet, gaya tombol, gaya input, dan mode gelap di kanan atas." />

    <div class="grid gap-6">
        @foreach (config('components') as $group => $pages)
            <section class="grid gap-3">
                <x-sk::heading level="2" size="4">{{ $group }}</x-sk::heading>
                <div class="grid gap-3" style="grid-template-columns:repeat(auto-fill,minmax(min(100%,16rem),1fr))">
                    @foreach ($pages as $slug => [$title, $description])
                        <x-sk::card :title="$title" :description="$description" :href="route('demo.component', $slug)" />
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
</x-layouts.demo>
