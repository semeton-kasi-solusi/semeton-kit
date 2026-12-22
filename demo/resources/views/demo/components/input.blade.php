<x-sk::card title="Dasar">
    <div class="sk-form-grid" style="--cols:2">
        <x-sk::input label="Nama lengkap" name="i_name" placeholder="cth. Baiq Nadia" required />
        <x-sk::input label="Email" name="i_email" type="email" icon="mail" placeholder="nama@contoh.test" hint="Dipakai untuk notifikasi." />
        <x-sk::input label="Gaji pokok" name="i_salary" prefix="Rp" placeholder="0" inputmode="numeric" />
        <x-sk::input label="Luas" name="i_area" suffix="m²" value="120" />
        <x-sk::input label="Kata sandi" name="i_pass" type="password" icon="lock" />
        <x-sk::input label="Pencarian" name="i_search" type="search" icon="search" placeholder="Cari nama, email, nomor..." />
    </div>
</x-sk::card>
<x-sk::card title="Status">
    <div class="sk-form-grid" style="--cols:2">
        <x-sk::input label="Error" name="i_err" value="nadia@" error="Format email belum benar." />
        <x-sk::input label="Error dengan awalan" name="i_err2" prefix="Rp" value="-5" error="Tidak boleh minus." />
        <x-sk::input label="Nonaktif" name="i_off" value="PGW-0221" disabled />
        <x-sk::input label="Hanya baca" name="i_ro" value="PGW-0221" readonly />
    </div>
</x-sk::card>
<x-sk::card title="Ukuran">
    <div class="sk-form-grid" style="--cols:3">
        <x-sk::input label="Kecil" name="i_sm" size="sm" placeholder="size=sm" />
        <x-sk::input label="Normal" name="i_md" placeholder="Bawaan" />
        <x-sk::input label="Besar" name="i_lg" size="lg" placeholder="size=lg" />
    </div>
</x-sk::card>
<x-sk::card title="Varian pill" description="Per isian lewat variant=pill, atau semua isian lewat data-input=pill di tag html.">
    <div class="sk-form-grid" style="--cols:2">
        <x-sk::input label="Nama lengkap" name="p_name" variant="pill" placeholder="cth. Baiq Nadia" />
        <x-sk::input label="Email" name="p_email" variant="pill" icon="mail" value="nadia@" error="Format email belum benar." />
        <x-sk::input label="Gaji pokok" name="p_salary" variant="pill" prefix="Rp" placeholder="0" />
        <x-sk::input label="Nonaktif" name="p_off" variant="pill" value="PGW-0221" disabled />
    </div>
</x-sk::card>
