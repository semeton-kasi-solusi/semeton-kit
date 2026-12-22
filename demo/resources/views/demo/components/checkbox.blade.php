@php($days = ['1' => 'Senin', '2' => 'Selasa', '3' => 'Rabu', '4' => ['label' => 'Kamis', 'disabled' => true]])
@php($types = ['a' => ['label' => 'Tetap', 'description' => 'Tanpa batas waktu'], 'b' => ['label' => 'Kontrak', 'description' => '12 bulan'], 'c' => ['label' => 'Magang', 'disabled' => true]])
<x-sk::card>
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
        <x-sk::choice-group label="Checkbox" name="c1" type="checkbox" :options="$days" :value="['1', '4']" />
        <x-sk::choice-group label="Checkbox: soft" name="c3" type="checkbox" variant="soft" :options="$days" :value="['1', '4']" />
        <x-sk::choice-group label="Checkbox: card" name="c4" type="checkbox" variant="card" :options="$types" :value="['a']" />
        <x-sk::choice-group label="Checkbox: chip" name="c5" type="checkbox" variant="chip" :options="$days" :value="['1', '2']" />
        <x-sk::checkbox name="k_agree" label="Saya menyetujui ketentuan" error="Wajib disetujui." />
    </div>
</x-sk::card>
