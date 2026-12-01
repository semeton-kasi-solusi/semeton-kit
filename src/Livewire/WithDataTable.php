<?php

namespace Semeton\Kit\Livewire;

/**
 * Trait untuk komponen Livewire (2, 3, 4) yang memakai tabel Semeton Kit.
 * Pakai bersama Livewire\WithPagination.
 *
 *   use WithPagination, WithDataTable;
 *   public function render() {
 *       $rows = DataTable::of(User::query())->searchable([...])->sortable([...])->filterable([...])
 *           ->apply($this->tableParams())->paginate($this->perPage);
 *       return view('...', compact('rows'));
 *   }
 */
trait WithDataTable
{
    public string $search = '';
    public ?string $sort = null;
    public string $dir = 'asc';
    public int $perPage = 10;
    public array $filter = [];

    protected function queryStringWithDataTable(): array
    {
        return [
            'search' => ['except' => '', 'as' => 'q'],
            'sort' => ['except' => null],
            'dir' => ['except' => 'asc'],
            'perPage' => ['except' => 10, 'as' => 'per_page'],
            'filter' => ['except' => []],
        ];
    }

    public function sortBy(string $column): void
    {
        $this->dir = $this->sort === $column && $this->dir === 'asc' ? 'desc' : 'asc';
        $this->sort = $column;
        $this->resetPage();
    }

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingFilter(): void { $this->resetPage(); }
    public function updatingPerPage(): void { $this->resetPage(); }

    public function tableParams(): array
    {
        return ['q' => $this->search, 'sort' => $this->sort, 'dir' => $this->dir, 'filter' => $this->filter];
    }
}
