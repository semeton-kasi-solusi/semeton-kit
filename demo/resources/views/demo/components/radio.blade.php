@php($types = ['a' => ['label' => 'Tetap', 'description' => 'Tanpa batas waktu'], 'b' => ['label' => 'Kontrak', 'description' => '12 bulan'], 'c' => ['label' => 'Magang', 'disabled' => true]])
<x-sk::card>
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
        <x-sk::choice-group label="Radio" name="r1" :options="$types" value="a" />
        <x-sk::choice-group label="Radio: outline" name="r3" variant="outline" :options="$types" value="a" />
        <x-sk::choice-group label="Radio: card" name="r4" variant="card" :options="$types" value="a" />
        <x-sk::choice-group label="Radio: segment" name="r5" variant="segment" :options="['d' => 'Hari', 'w' => 'Minggu', 'm' => 'Bulan']" value="d" />
    </div>
</x-sk::card>
