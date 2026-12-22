<x-sk::card>
    <div class="sk-form-grid" style="--cols:2">
        <x-sk::datepicker label="Tanggal bergabung" name="joined_at" required />
        <x-sk::datepicker label="Periode cuti (rentang)" name="leave" mode="range" placeholder="Pilih rentang tanggal" />
        <x-sk::datepicker label="Jadwal rapat (tanggal & jam)" name="meeting_at" time placeholder="Pilih tanggal & jam" />
        <x-sk::datepicker label="Jam" name="d_time" time-only placeholder="Pilih jam" />
        <x-sk::datepicker label="Error" name="d_err" error="Tanggal wajib diisi." />
        <x-sk::datepicker label="Varian pill" name="d_pill" variant="pill" />
    </div>
</x-sk::card>
