<x-sk::card>
    <div class="demo-row">
        <x-sk::button x-data x-on:click="SK.loading.wrap(new Promise(r => setTimeout(r, 1500)), 'Memproses data…')">Overlay loading</x-sk::button>
        <x-sk::button variant="primary" x-data="{ busy: false }" x-bind:class="busy && 'is-loading'" x-on:click="busy = true; setTimeout(() => busy = false, 1500)">Tombol loading</x-sk::button>
    </div>
</x-sk::card>
<x-sk::card title="Spinner & skeleton">
    <div class="grid gap-6 md:grid-cols-3 items-center">
        <div class="demo-row"><x-sk::spinner size="sm" /><x-sk::spinner /><x-sk::spinner size="lg" /></div>
        <div class="flex items-center gap-3"><x-sk::skeleton circle width="2.25rem" /><x-sk::skeleton :lines="2" class="grow" /></div>
        <x-sk::skeleton :lines="3" />
    </div>
</x-sk::card>
