<?php

namespace Semeton\Kit;

use Closure;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Helper query serverside untuk <x-sk::datatable> dan <x-sk::select url="...">.
 *
 *   return DataTable::of(User::query())
 *       ->searchable(['name', 'email', 'department.name'])
 *       ->sortable(['name', 'email', 'created_at'])
 *       ->filterable(['status', 'department_id', 'year' => fn ($q, $v) => $q->whereYear('created_at', $v)])
 *       ->defaultSort('name')
 *       ->toResponse($request, fn ($u) => [...]);
 *
 * Semua kolom sort/filter WAJIB di-whitelist; parameter lain diabaikan.
 */
class DataTable
{
    protected array $searchable = [];
    protected array $sortable = [];
    protected array $filters = [];
    protected ?string $defaultSort = null;
    protected string $defaultDir = 'asc';
    protected int $maxPerPage = 100;

    public function __construct(protected EloquentBuilder|QueryBuilder $query) {}

    public static function of(EloquentBuilder|QueryBuilder $query): static
    {
        return new static($query);
    }

    public function searchable(array $columns): static
    {
        $this->searchable = $columns;

        return $this;
    }

    /** ['name', 'email'] atau ['dept' => 'departments.name'] (alias => kolom) atau ['x' => fn ($q, $dir) => ...] */
    public function sortable(array $columns): static
    {
        foreach ($columns as $key => $col) {
            $this->sortable[is_int($key) ? $col : $key] = $col;
        }

        return $this;
    }

    /** ['status'] (where =, atau whereIn bila nilainya array) atau ['year' => fn ($q, $value) => ...] */
    public function filterable(array $filters): static
    {
        foreach ($filters as $key => $f) {
            $this->filters[is_int($key) ? $f : $key] = $f;
        }

        return $this;
    }

    public function defaultSort(string $column, string $dir = 'asc'): static
    {
        $this->defaultSort = $column;
        $this->defaultDir = strtolower($dir) === 'desc' ? 'desc' : 'asc';

        return $this;
    }

    public function maxPerPage(int $n): static
    {
        $this->maxPerPage = $n;

        return $this;
    }

    /**
     * Terapkan pencarian, filter, dan urutan.
     * $params: ['q' => , 'sort' => , 'dir' => , 'filter' => [...]] — sama dengan query string <x-sk::datatable>,
     * juga cocok dipakai dari komponen Livewire.
     */
    public function apply(array $params): EloquentBuilder|QueryBuilder
    {
        $q = $this->query;
        $term = trim($this->scalar($params, 'q') ?? '');

        if ($term !== '' && $this->searchable) {
            $q->where(function ($w) use ($term) {
                $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $term).'%';
                foreach ($this->searchable as $col) {
                    if ($col instanceof Closure) {
                        $w->orWhere(fn ($x) => $col($x, $term));
                    } elseif (str_contains($col, '.') && $w instanceof EloquentBuilder) {
                        [$rel, $field] = [substr($col, 0, strrpos($col, '.')), substr($col, strrpos($col, '.') + 1)];
                        $w->orWhereHas($rel, fn ($r) => $r->where($field, 'like', $like));
                    } else {
                        $w->orWhere($col, 'like', $like);
                    }
                }
            });
        }

        foreach ((array) ($params['filter'] ?? []) as $key => $value) {
            if ($value === '' || $value === null || ! array_key_exists($key, $this->filters)) {
                continue;
            }
            $f = $this->filters[$key];
            if ($f instanceof Closure) {
                $f($q, $value);
            } elseif (is_array($value)) {
                $q->whereIn($f, array_filter($value, 'is_scalar'));
            } else {
                $q->where($f, $value);
            }
        }

        $sort = $this->scalar($params, 'sort');
        $requestedDir = $this->scalar($params, 'dir');
        $dir = strtolower($requestedDir ?? $this->defaultDir) === 'desc' ? 'desc' : 'asc';
        if (! $sort || ! array_key_exists($sort, $this->sortable)) {
            $sort = $this->defaultSort;
            $dir = $requestedDir !== null ? $dir : $this->defaultDir;
        }
        if ($sort) {
            $col = $this->sortable[$sort] ?? $sort;
            $col instanceof Closure ? $col($q, $dir) : $q->orderBy($col, $dir);
        }

        return $q;
    }

    /** Nilai parameter sebagai string; array dari URL (?q[]=a) diabaikan. */
    private function scalar(array $params, string $key): ?string
    {
        $value = $params[$key] ?? null;

        return is_scalar($value) ? (string) $value : null;
    }

    /** Paginasi + format JSON untuk <x-sk::datatable>. */
    public function toResponse(Request $request, ?Closure $map = null): JsonResponse
    {
        $perPage = min(max((int) $request->input('per_page', 10), 1), $this->maxPerPage);
        $page = $this->apply($request->all())->paginate($perPage, ['*'], 'page', max(1, (int) $request->input('page', 1)));
        $items = collect($page->items());

        return response()->json([
            'data' => $map ? $items->map($map)->values() : $items->values(),
            'meta' => [
                'page' => $page->currentPage(),
                'per_page' => $page->perPage(),
                'total' => $page->total(),
                'last_page' => $page->lastPage(),
            ],
        ]);
    }

    /** Format JSON untuk <x-sk::select url="...">: { data: [{id, text, description?}], meta: {page, has_more} } */
    public function toSelect(Request $request, string|Closure $text = 'name', string $id = 'id', string|Closure|null $description = null): JsonResponse
    {
        $perPage = min(max((int) $request->input('per_page', 20), 1), $this->maxPerPage);
        $page = max(1, (int) $request->input('page', 1));
        $rows = $this->apply($request->all())->simplePaginate($perPage, ['*'], 'page', $page);

        $pick = fn ($row, $f) => $f instanceof Closure ? $f($row) : data_get($row, $f);

        return response()->json([
            'data' => collect($rows->items())->map(fn ($r) => array_filter([
                'id' => data_get($r, $id),
                'text' => $pick($r, $text),
                'description' => $description ? $pick($r, $description) : null,
            ], fn ($v) => $v !== null))->values(),
            'meta' => ['page' => $page, 'has_more' => $rows->hasMorePages()],
        ]);
    }
}
