<x-layouts.demo title="Tabel API">
    <div class="flex items-center justify-between gap-4 mb-6 flex-wrap">
        <div>
            <h1 class="text-2xl font-semibold">Pegawai</h1>
            <p class="demo-p" style="margin:0">&lt;x-sk::datatable&gt;: pencarian, filter, sort, dan paginasi serverside lewat JSON.</p>
        </div>
        <div class="demo-row">
            <x-sk::button icon="download">Ekspor</x-sk::button>
            <x-sk::button variant="primary" icon="plus">Tambah pegawai</x-sk::button>
        </div>
    </div>

    <x-sk::datatable id="employees" :url="route('api.employees')" entity="pegawai" sync-url search-placeholder="Cari nama, email, nomor…"
        :columns="[
            ['key' => 'name', 'label' => 'Nama', 'sortable' => true, 'format' => 'user', 'sub' => 'position'],
            ['key' => 'employee_no', 'label' => 'No. Pegawai', 'sortable' => true],
            ['key' => 'department', 'label' => 'Departemen', 'sortable' => true],
            ['key' => 'location', 'label' => 'Lokasi', 'sortable' => true],
            ['key' => 'email', 'label' => 'Email', 'sortable' => true, 'class' => 'is-muted'],
            ['key' => 'status', 'label' => 'Status', 'sortable' => true, 'format' => 'badge',
                'badges' => ['active' => 'success', 'end_date' => 'warning', 'probation' => 'violet', 'intern' => 'info'],
                'labels' => \App\Models\Employee::STATUSES],
        ]"
        :filters="[
            ['key' => 'department', 'label' => 'Departemen', 'options' => $departments->all()],
            ['key' => 'location', 'label' => 'Lokasi', 'options' => array_combine(\App\Models\Employee::LOCATIONS, \App\Models\Employee::LOCATIONS)],
            ['key' => 'status', 'label' => 'Status', 'options' => \App\Models\Employee::STATUSES],
        ]">
        <x-slot:actions>
            <x-sk::dropdown align="end">
                <x-slot:trigger><x-sk::button size="sm" square icon="more" aria-label="Aksi" /></x-slot:trigger>
                <x-sk::menu-item icon="eye" x-on:click="SK.toast.info('Lihat ' + row.name)">Lihat detail</x-sk::menu-item>
                <x-sk::menu-item icon="pencil" x-on:click="SK.toast.info('Ubah ' + row.name)">Ubah</x-sk::menu-item>
                <x-sk::menu-separator />
                <x-sk::menu-item icon="trash" danger x-on:click="if (await $skConfirm({ title: 'Hapus ' + row.name + '?', message: 'Data tidak bisa dikembalikan.', variant: 'danger' })) SK.toast.success(row.name + ' dihapus (simulasi)')">Hapus</x-sk::menu-item>
            </x-sk::dropdown>
        </x-slot:actions>
    </x-sk::datatable>
</x-layouts.demo>
