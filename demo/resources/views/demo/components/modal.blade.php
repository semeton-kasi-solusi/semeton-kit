<x-sk::card>
    <div class="demo-row">
        <x-sk::button data-sk-modal-open="modal-demo">Buka modal</x-sk::button>
        <x-sk::button data-sk-modal-open="modal-form" variant="primary" icon="plus">Modal form</x-sk::button>
    </div>
</x-sk::card>

<x-sk::modal id="modal-demo" title="Detail pegawai" description="Informasi singkat.">
    <p class="text-sm" style="color:var(--sk-muted)">Modal memakai elemen &lt;dialog&gt; bawaan browser: fokus terkunci, ESC dan klik backdrop menutup modal.</p>
    <x-slot:footer><x-sk::button data-sk-modal-close>Tutup</x-sk::button></x-slot:footer>
</x-sk::modal>

<x-sk::modal id="modal-form" title="Tambah pegawai" size="lg" static>
    <div class="sk-form-grid" style="--cols:2">
        <x-sk::input label="Nama" name="m_name" />
        <x-sk::select label="Departemen" name="m_dept" searchable :options="$departments" placeholder="Pilih…" />
        <x-sk::datepicker label="Tanggal lahir" name="m_dob" />
        <x-sk::select label="Atasan" name="m_mgr" :url="route('api.employees.select')" placeholder="Cari…" />
    </div>
    <x-slot:footer>
        <x-sk::button data-sk-modal-close>Batal</x-sk::button>
        <x-sk::button variant="primary" x-data x-on:click="$el.closest('dialog').close(); SK.toast.success('Pegawai ditambahkan')">Simpan</x-sk::button>
    </x-slot:footer>
</x-sk::modal>
