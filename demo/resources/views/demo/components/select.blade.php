<x-sk::card>
    <div class="sk-form-grid" style="--cols:2">
        <x-sk::select label="Departemen (native)" name="department_id" :options="$departments" placeholder="Pilih departemen" required />
        <x-sk::select label="Lokasi (dengan pencarian)" name="location" searchable clearable placeholder="Cari lokasi…" :options="['Mataram' => 'Mataram', 'Jakarta' => 'Jakarta', 'Bandung' => 'Bandung', 'Surabaya' => 'Surabaya', 'Denpasar' => 'Denpasar']" />
        <x-sk::select label="Atasan (serverside)" name="manager_id" :url="route('api.employees.select')" placeholder="Ketik nama atau nomor pegawai…" clearable hint="Data dimuat dari server, scroll untuk memuat lebih banyak." />
        <x-sk::select label="Tim (multi)" name="team" multiple :url="route('api.employees.select')" placeholder="Pilih anggota tim…" />
        <x-sk::select label="Departemen induk" name="dept_parent" :options="$departments" placeholder="Pilih departemen" />
        <x-sk::select label="Jabatan (bergantung departemen)" name="position" :url="route('api.positions.select')" depends-on="dept_parent" depends-param="filter[department_id]" placeholder="Pilih departemen dulu" hint="Select bertingkat: nilai departemen dikirim ke server." />
        <x-sk::select label="Keahlian (tag bebas)" name="skills" multiple tags placeholder="Ketik lalu Enter…" :options="['laravel' => 'Laravel', 'livewire' => 'Livewire', 'tailwind' => 'Tailwind CSS']" :value="['laravel']" />
        <x-sk::select label="Varian pill" name="s_pill" variant="pill" :options="$departments" placeholder="Pilih departemen" />
    </div>
</x-sk::card>
