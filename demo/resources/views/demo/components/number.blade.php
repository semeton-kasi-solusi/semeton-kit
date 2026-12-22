<x-sk::card>
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
        <x-sk::number label="Angka" name="n2" value="12" min="0" max="13" />
        <x-sk::number label="Angka: sides" name="n1" value="0" min="0" max="30" variant="sides" />
        <x-sk::number label="Angka: round" name="n3" value="2" min="0" max="30" variant="round" />
        <x-sk::number label="Angka: plain" name="n5" value="45" max="30" suffix="hari" variant="plain" error="Paling banyak 30." />
    </div>
</x-sk::card>
