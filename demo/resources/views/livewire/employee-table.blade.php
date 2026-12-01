<div>
    <div class="sk-datatable">
        <div class="sk-table-toolbar">
            <div class="sk-input-group has-start sk-table-search">
                <span class="sk-input-icon is-start"><x-sk::icon name="search" /></span>
                <input type="search" class="sk-input" wire:model.live.debounce.300ms="search" placeholder="Cari nama, email, nomor…">
            </div>
            <div class="sk-table-filters">
                <x-sk::filter label="Departemen" wire:model.live="filter.department" align="end" :value="$filter['department'] ?? ''" :options="$departments->all()" />
                <x-sk::filter label="Status" wire:model.live="filter.status" align="end" :value="$filter['status'] ?? ''" :options="\App\Models\Employee::STATUSES" />
                <x-sk::button variant="primary" icon="plus" data-sk-modal-open="lw-create">Tambah</x-sk::button>
            </div>
        </div>

        <x-sk::table loading>
            <x-slot:head>
                <x-sk::th sort="name" :current="$sort ?? 'name'" :dir="$dir" wire:click="sortBy('name')">Nama</x-sk::th>
                <x-sk::th sort="employee_no" :current="$sort" :dir="$dir" wire:click="sortBy('employee_no')">No. Pegawai</x-sk::th>
                <x-sk::th>Departemen</x-sk::th>
                <x-sk::th sort="location" :current="$sort" :dir="$dir" wire:click="sortBy('location')">Lokasi</x-sk::th>
                <x-sk::th sort="joined_at" :current="$sort" :dir="$dir" wire:click="sortBy('joined_at')">Bergabung</x-sk::th>
                <x-sk::th sort="status" :current="$sort" :dir="$dir" wire:click="sortBy('status')">Status</x-sk::th>
                <th class="is-actions"><span class="sr-only">Aksi</span></th>
            </x-slot:head>
            @forelse ($rows as $e)
                <tr wire:key="emp-{{ $e->id }}">
                    <td><div class="sk-cell-user"><x-sk::avatar :name="$e->name" /><span><span class="sk-cell-title">{{ $e->name }}</span><span class="sk-cell-sub">{{ $e->position }}</span></span></div></td>
                    <td>{{ $e->employee_no }}</td>
                    <td>{{ $e->department->name }}</td>
                    <td>{{ $e->location }}</td>
                    <td class="is-muted">{{ $e->joined_at->translatedFormat('j M Y') }}</td>
                    <td><x-sk::badge :variant="['active' => 'success', 'end_date' => 'warning', 'probation' => 'violet', 'intern' => 'info'][$e->status]">{{ \App\Models\Employee::STATUSES[$e->status] }}</x-sk::badge></td>
                    <td class="is-actions">
                        <x-sk::button size="sm" variant="ghost" square icon="trash" aria-label="Hapus"
                            wire:click="delete({{ $e->id }})" data-sk-confirm="Hapus {{ $e->name }}?" data-sk-confirm-variant="danger" />
                    </td>
                </tr>
            @empty
                <tr class="sk-table-empty"><td colspan="7"><x-sk::empty title="Tidak ada pegawai" description="Coba ubah kata kunci atau filter." /></td></tr>
            @endforelse
        </x-sk::table>
        <x-sk::pagination :paginator="$rows" entity="pegawai" livewire :per-page-options="[10, 25, 50]" />
    </div>

    <x-sk::modal id="lw-create" title="Tambah pegawai" description="Form Livewire dengan validasi server." size="lg" static>
        <form wire:submit="save" id="lw-create-form" class="grid gap-4" novalidate>
            <div class="sk-form-grid" style="--cols:2">
                <x-sk::input label="Nama" wire:model="name" required />
                <x-sk::select label="Departemen" wire:model="department_id" searchable :options="$departments" placeholder="Pilih…" required />
                <x-sk::select label="Atasan" wire:model="manager_id" :url="route('api.employees.select')" placeholder="Cari pegawai…" clearable />
                <x-sk::datepicker label="Tanggal bergabung" wire:model="joined_at" required />
            </div>
            <x-sk::textarea label="Catatan" wire:model="notes" maxlength="200" autosize />
            <x-sk::switch wire:model="active" label="Langsung aktif" />
            <x-sk::upload label="Dokumen" wire:model="docs" multiple accept=".pdf,image/*" :max-size="2048" />
        </form>
        <x-slot:footer>
            <x-sk::button data-sk-modal-close>Batal</x-sk::button>
            <x-sk::button type="submit" form="lw-create-form" variant="primary">Simpan</x-sk::button>
        </x-slot:footer>
    </x-sk::modal>
</div>
