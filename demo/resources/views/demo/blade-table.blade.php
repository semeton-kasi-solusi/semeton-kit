<x-layouts.demo title="Tabel Blade" :breadcrumb="[['label' => 'Data'], ['label' => 'Tabel', 'href' => route('demo.table')], ['label' => 'Tabel Blade']]">
    <x-sk::page-header title="Tabel Blade (tanpa JS)" description="Komponen table, th, dan pagination dengan form GET biasa, cocok untuk app lama." />
    <div class="sk-datatable">
        <form method="GET" class="sk-table-toolbar">
            <div class="sk-input-group has-start sk-table-search">
                <span class="sk-input-icon is-start"><x-sk::icon name="search" /></span>
                <input type="search" name="q" value="{{ is_string(request('q')) ? request('q') : '' }}" class="sk-input" placeholder="Cari… (Enter)">
            </div>
            <div class="sk-table-filters">
                <x-sk::filter label="Lokasi" name="filter[location]" submit align="end" :options="array_combine(\App\Models\Employee::LOCATIONS, \App\Models\Employee::LOCATIONS)" />
                <x-sk::filter label="Status" name="filter[status]" submit align="end" :options="\App\Models\Employee::STATUSES" />
            </div>
        </form>
        <x-sk::table>
            <x-slot:head>
                <x-sk::th sort="name" :current="request('sort', 'name')" :dir="request('dir', 'asc')" :href="true">Nama</x-sk::th>
                <x-sk::th sort="employee_no" :current="request('sort')" :dir="request('dir')" :href="true">No. Pegawai</x-sk::th>
                <x-sk::th>Departemen</x-sk::th>
                <x-sk::th sort="location" :current="request('sort')" :dir="request('dir')" :href="true">Lokasi</x-sk::th>
                <x-sk::th sort="status" :current="request('sort')" :dir="request('dir')" :href="true">Status</x-sk::th>
                <th class="is-actions"><span class="sr-only">Aksi</span></th>
            </x-slot:head>
            @forelse ($rows as $e)
                <tr>
                    <td><div class="sk-cell-user"><x-sk::avatar :name="$e->name" /><span><span class="sk-cell-title">{{ $e->name }}</span><span class="sk-cell-sub">{{ $e->position }}</span></span></div></td>
                    <td>{{ $e->employee_no }}</td>
                    <td>{{ $e->department->name }}</td>
                    <td>{{ $e->location }}</td>
                    <td><x-sk::badge :variant="['active' => 'success', 'end_date' => 'warning', 'probation' => 'violet', 'intern' => 'info'][$e->status]">{{ \App\Models\Employee::STATUSES[$e->status] }}</x-sk::badge></td>
                    <td class="is-actions">
                        <x-sk::dropdown align="end">
                            <x-slot:trigger><x-sk::button size="sm" square icon="more" aria-label="Aksi" /></x-slot:trigger>
                            <x-sk::menu-item icon="pencil" href="#">Ubah</x-sk::menu-item>
                            <x-sk::menu-item icon="trash" danger href="{{ route('demo.destroy', $e) }}" data-sk-confirm="Hapus {{ $e->name }}?" data-sk-method="DELETE">Hapus</x-sk::menu-item>
                        </x-sk::dropdown>
                    </td>
                </tr>
            @empty
                <tr class="sk-table-empty"><td colspan="6"><x-sk::empty title="Tidak ada pegawai" /></td></tr>
            @endforelse
        </x-sk::table>
        <x-sk::pagination :paginator="$rows" entity="pegawai" />
    </div>
</x-layouts.demo>
