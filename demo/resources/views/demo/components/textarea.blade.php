<x-sk::card>
    <div class="sk-form-grid" style="--cols:2">
        <x-sk::textarea label="Autosize & penghitung" name="t_bio" maxlength="200" autosize placeholder="Tulis catatan singkat…" hint="Tinggi menyesuaikan isi." />
        <x-sk::textarea label="Biasa" name="t_note" placeholder="Tulis catatan…" />
        <x-sk::textarea label="Error" name="t_err" value="abc" error="Terlalu pendek." />
        <x-sk::textarea label="Varian pill" name="t_pill" variant="pill" placeholder="Tulis catatan…" />
    </div>
</x-sk::card>
