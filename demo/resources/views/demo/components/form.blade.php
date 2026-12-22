<form method="POST" action="{{ route('demo.submit') }}" enctype="multipart/form-data" data-sk-loading novalidate>
    @csrf
    <x-sk::card>
        <div class="sk-form-grid" style="--cols:2">
            <x-sk::input label="Nama lengkap" name="name" placeholder="cth. Baiq Nadia" required />
            <x-sk::input label="Email" name="email" type="email" icon="mail" placeholder="nama@contoh.test" hint="Dipakai untuk notifikasi." required />
            <x-sk::input label="Gaji pokok" name="salary" prefix="Rp" placeholder="0" inputmode="numeric" />
            <x-sk::input label="Kata sandi" name="password" type="password" icon="lock" />

            <x-sk::select label="Departemen (native)" name="department_id" :options="$departments" placeholder="Pilih departemen" required />
            <x-sk::select label="Lokasi (dengan pencarian)" name="location" searchable clearable placeholder="Cari lokasi…"
                :options="['Mataram' => 'Mataram', 'Jakarta' => 'Jakarta', 'Bandung' => 'Bandung', 'Surabaya' => 'Surabaya', 'Denpasar' => 'Denpasar']" />

            <x-sk::select label="Atasan (serverside)" name="manager_id" :url="route('api.employees.select')" placeholder="Ketik nama atau nomor pegawai…" clearable hint="Data dimuat dari server, scroll untuk memuat lebih banyak." />
            <x-sk::select label="Tim (multi)" name="team" multiple :url="route('api.employees.select')" placeholder="Pilih anggota tim…" />

            <x-sk::select label="Departemen induk" name="dept_parent" :options="$departments" placeholder="Pilih departemen" />
            <x-sk::select label="Jabatan (bergantung departemen)" name="position" :url="route('api.positions.select')" depends-on="dept_parent" depends-param="filter[department_id]" placeholder="Pilih departemen dulu" hint="Select bertingkat: nilai departemen dikirim ke server." />

            <x-sk::select label="Keahlian (tag bebas)" name="skills" multiple tags placeholder="Ketik lalu Enter…" :options="['laravel' => 'Laravel', 'livewire' => 'Livewire', 'tailwind' => 'Tailwind CSS']" :value="['laravel']" />
            <x-sk::datepicker label="Tanggal bergabung" name="joined_at" required />

            <x-sk::datepicker label="Periode cuti (rentang)" name="leave" mode="range" placeholder="Pilih rentang tanggal" />
            <x-sk::datepicker label="Jadwal rapat (tanggal & jam)" name="meeting_at" time placeholder="Pilih tanggal & jam" />
        </div>

        <div class="grid gap-4 mt-4">
            <x-sk::textarea label="Catatan" name="bio" maxlength="200" autosize placeholder="Tulis catatan singkat…" hint="Tinggi menyesuaikan isi." />
            <div class="grid gap-6 md:grid-cols-3">
                <x-sk::choice-group label="Jenis kelamin" name="gender" :options="['l' => 'Laki-laki', 'p' => 'Perempuan']" inline />
                <x-sk::choice-group label="Notifikasi" name="notify" type="checkbox" :options="['email' => 'Email', 'wa' => 'WhatsApp', 'sms' => 'SMS']" :value="['email']" />
                <div class="grid gap-2">
                    <span class="sk-label">Preferensi</span>
                    <x-sk::switch name="public" label="Profil publik" description="Terlihat oleh semua pegawai." checked />
                    <x-sk::checkbox name="agree" label="Saya menyetujui ketentuan" />
                </div>
            </div>
            <x-sk::upload label="Lampiran" name="files" multiple accept=".pdf,image/*" :max-size="2048" :max-files="5" />
        </div>

        <x-slot:footer>
            <x-sk::button type="reset" variant="ghost">Reset</x-sk::button>
            <x-sk::button type="submit" variant="primary">Simpan</x-sk::button>
        </x-slot:footer>
    </x-sk::card>
</form>
