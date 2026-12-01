<?php

namespace App\Livewire;

use App\Models\Department;
use App\Models\Employee;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Semeton\Kit\DataTable;
use Semeton\Kit\Livewire\WithDataTable;

class EmployeeTable extends Component
{
    use WithPagination, WithDataTable, WithFileUploads;

    // Form tambah
    public string $name = '';
    public string $department_id = '';
    public ?string $manager_id = null;
    public string $joined_at = '';
    public string $notes = '';
    public bool $active = true;
    public array $docs = [];

    public function save(): void
    {
        $this->validate([
            'name' => 'required|min:3',
            'department_id' => 'required',
            'joined_at' => 'required|date',
            'notes' => 'nullable|max:200',
            'docs.*' => 'file|max:2048',
        ], [], ['name' => 'nama', 'department_id' => 'departemen', 'joined_at' => 'tanggal bergabung']);

        $this->reset('name', 'department_id', 'manager_id', 'joined_at', 'notes', 'docs');
        $this->dispatch('sk-modal-close', id: 'lw-create');
        $this->dispatch('sk-toast', type: 'success', title: 'Tersimpan', message: 'Pegawai baru ditambahkan (simulasi).');
    }

    public function delete(int $id): void
    {
        $e = Employee::findOrFail($id);
        $this->dispatch('sk-toast', type: 'success', message: "{$e->name} dihapus (simulasi).");
    }

    public function render()
    {
        $rows = DataTable::of(Employee::query()->with('department'))
            ->searchable(['name', 'email', 'employee_no'])
            ->sortable(['name', 'employee_no', 'location', 'status', 'joined_at'])
            ->filterable(['status', 'location', 'department' => 'department_id'])
            ->defaultSort('name')
            ->apply($this->tableParams())
            ->paginate($this->perPage);

        return view('livewire.employee-table', [
            'rows' => $rows,
            'departments' => Department::pluck('name', 'id'),
        ]);
    }
}
