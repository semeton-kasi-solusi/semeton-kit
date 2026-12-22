<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Semeton\Kit\DataTable;
use Semeton\Kit\SemetonKit;

class DemoController extends Controller
{
    public function components()
    {
        return view('demo.components');
    }

    public function component(string $page)
    {
        [$title, $description] = collect(config('components'))->collapse()->get($page) ?? abort(404);

        return view('demo.component', compact('page', 'title', 'description') + [
            'departments' => Department::pluck('name', 'id'),
            'icons' => $page === 'icon' ? $this->iconNames() : [],
        ]);
    }

    /** Nama ikon dibaca dari komponen icon milik kit. */
    private function iconNames(): array
    {
        preg_match_all("/^\s*'([a-z0-9-]+)' => '</m", file_get_contents(view()->getFinder()->find('sk::components.icon')), $m);

        return $m[1];
    }

    public function submit(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
            'department_id' => 'required',
            'joined_at' => 'required|date',
            'bio' => 'nullable|max:200',
            'agree' => 'accepted',
            'files.*' => 'file|max:2048',
        ], [], ['name' => 'nama', 'department_id' => 'departemen', 'joined_at' => 'tanggal bergabung', 'agree' => 'persetujuan']);

        SemetonKit::flash('success', 'Data berhasil disimpan.', 'Tersimpan');

        return back();
    }

    public function destroy(Employee $employee)
    {
        // Demo: tidak benar-benar menghapus.
        return back()->with('success', "Pegawai {$employee->name} dihapus (simulasi).");
    }

    public function table()
    {
        return view('demo.table', ['departments' => Department::pluck('name', 'id')]);
    }

    public function bladeTable(Request $request)
    {
        $table = DataTable::of(Employee::query()->with('department'))
            ->searchable(['name', 'email', 'employee_no'])
            ->sortable(['name', 'employee_no', 'location', 'status'])
            ->filterable(['status', 'location'])
            ->defaultSort('name');
        $rows = $table->apply($request->all())->paginate(10)->withQueryString();

        return view('demo.blade-table', compact('rows'));
    }

    public function livewire()
    {
        return view('demo.livewire');
    }

    /** JSON untuk <x-sk::datatable> */
    public function employees(Request $request)
    {
        return DataTable::of(Employee::query()->with('department'))
            ->searchable(['name', 'email', 'employee_no', 'position', 'department.name'])
            ->sortable([
                'name', 'employee_no', 'location', 'email', 'status', 'joined_at', 'salary',
                'department' => fn ($q, $dir) => $q->orderBy(Department::select('name')->whereColumn('departments.id', 'employees.department_id'), $dir),
            ])
            ->filterable(['status', 'location', 'department' => 'department_id'])
            ->defaultSort('name')
            ->toResponse($request, fn (Employee $e) => [
                'id' => $e->id,
                'name' => $e->name,
                'position' => $e->position,
                'employee_no' => $e->employee_no,
                'department' => $e->department->name,
                'location' => $e->location,
                'email' => $e->email,
                'status' => $e->status,
                'joined_at' => $e->joined_at->toDateString(),
                'salary' => $e->salary,
            ]);
    }

    /** JSON untuk <x-sk::select url="..."> */
    public function employeeOptions(Request $request)
    {
        return DataTable::of(Employee::query())
            ->searchable(['name', 'employee_no'])
            ->filterable(['department_id'])
            ->defaultSort('name')
            ->toSelect($request, 'name', 'id', fn ($e) => "{$e->employee_no} · {$e->position}");
    }

    public function positionOptions(Request $request)
    {
        return DataTable::of(Employee::query()->select('position')->distinct())
            ->searchable(['position'])
            ->filterable(['department_id'])
            ->defaultSort('position')
            ->toSelect($request, 'position', 'position');
    }
}
