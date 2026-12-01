{{--
  Tabel serverside (Blade/API). Endpoint memakai \Semeton\Kit\DataTable::of(...)->toResponse($request).

  <x-sk::datatable :url="route('api.employees')" entity="pegawai"
      :columns="[
          ['key' => 'name', 'label' => 'Nama', 'sortable' => true, 'format' => 'user', 'sub' => 'position', 'avatar' => 'photo'],
          ['key' => 'status', 'label' => 'Status', 'format' => 'badge', 'badges' => ['active' => 'success']],
      ]"
      :filters="[['key' => 'status', 'label' => 'Status', 'options' => [['value' => 'active', 'label' => 'Aktif']]]]">
      <x-slot:actions> ... markup Alpine, variabel `row` tersedia ... </x-slot:actions>
  </x-sk::datatable>

  format kolom: text | user | stack | badge | boolean | number | currency | date | datetime | link
  Slot `row` (opsional) menggantikan sel otomatis: isi dengan <td x-text="row.xxx"></td>.
--}}
@props([
    'url', 'columns' => [], 'filters' => [], 'perPage' => 10, 'perPageOptions' => [10, 25, 50, 100],
    'sort' => null, 'dir' => 'asc', 'key' => 'id', 'syncUrl' => false, 'id' => null,
    'entity' => 'data', 'searchPlaceholder' => 'Cari…', 'search' => true, 'striped' => false, 'compact' => false,
])
@php
    $cols = collect($columns)->map(fn ($c) => $c + ['sortable' => false, 'align' => null])->values();
    $filterDefs = collect($filters)->map(function ($f) {
        $f['options'] = collect($f['options'] ?? [])->map(fn ($l, $v) => is_array($l) ? $l : ['value' => (string) $v, 'label' => $l])->values()->all();
        return $f;
    })->values();
    $colspan = $cols->count() + (isset($actions) ? 1 : 0);
    $cfg = ['url' => $url, 'columns' => $cols, 'filters' => $filterDefs, 'perPage' => $perPage, 'sort' => $sort, 'dir' => $dir, 'syncUrl' => $syncUrl, 'id' => $id];
@endphp
<div {{ $attributes->class(['sk-datatable']) }} x-data="skDatatable(@js($cfg))" @if($id) id="{{ $id }}" @endif>
    @if ($search || $filterDefs->isNotEmpty() || isset($toolbar))
        <div class="sk-table-toolbar">
            @if ($search)
                <div class="sk-input-group has-start sk-table-search">
                    <span class="sk-input-icon is-start"><x-sk::icon name="search" /></span>
                    <input type="search" class="sk-input" x-model="q" placeholder="{{ $searchPlaceholder }}" aria-label="Cari {{ $entity }}">
                </div>
            @endif
            {{ $toolbar ?? '' }}
            @if ($filterDefs->isNotEmpty())
                <div class="sk-table-filters">
                    <template x-for="f in filterDefs" :key="f.key">
                        <div class="sk-dropdown" x-data="skDropdown({ align: 'end' })" x-on:keydown="open && onKey($event)">
                            <button type="button" class="sk-btn sk-filter-btn" x-ref="trigger" x-on:click="toggle()" :class="filters[f.key] !== '' && 'is-set'" :aria-expanded="open">
                                <span x-text="f.label + ':'"></span> <strong x-text="filterLabel(f)"></strong>
                                <x-sk::icon name="chevron-down" class="sk-chev" />
                            </button>
                            <template x-teleport="body">
                                <div class="sk-menu" x-ref="menu" x-show="open" x-cloak role="menu" x-on:keydown="onKey($event)"
                                    x-on:click.outside="if (! $refs.trigger.contains($event.target)) close()">
                                    <button type="button" class="sk-menu-item" x-on:click="filters[f.key] = ''; close(true)">
                                        <span x-text="f.allLabel || 'Semua'"></span><x-sk::icon name="check" class="sk-menu-check" x-show="filters[f.key] === ''" />
                                    </button>
                                    <div class="sk-menu-sep"></div>
                                    <template x-for="o in f.options" :key="o.value">
                                        <button type="button" class="sk-menu-item" x-on:click="filters[f.key] = o.value; close(true)">
                                            <span x-text="o.label"></span><x-sk::icon name="check" class="sk-menu-check" x-show="String(filters[f.key]) === String(o.value)" />
                                        </button>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            @endif
        </div>
    @endif

    <div class="sk-table-wrap" :aria-busy="loading">
        <table @class(['sk-table', 'sk-table-striped' => $striped, 'sk-table-compact' => $compact])>
            <thead>
                <tr>
                    <template x-for="c in columns" :key="c.key">
                        <th :class="c.align ? 'is-' + c.align : ''" :aria-sort="c.sortable ? ariaSort(c.key) : null" :style="c.width ? 'width:' + c.width : ''">
                            <template x-if="c.sortable">
                                <button type="button" class="sk-th-sort" :class="sort === c.key && 'is-active'" x-on:click="sortBy(c.key)">
                                    <span x-text="c.label"></span><span x-html="sortIcon(c.key)" style="display:inline-flex"></span>
                                </button>
                            </template>
                            <template x-if="! c.sortable"><span x-text="c.label"></span></template>
                        </th>
                    </template>
                    @isset($actions)<th class="is-actions"><span class="sr-only">Aksi</span></th>@endisset
                </tr>
            </thead>
            <tbody>
                {{-- Skeleton saat pertama dimuat --}}
                <template x-for="i in (loading && ! loaded ? Math.min(meta.per_page, 6) : 0)" :key="'sk' + i">
                    <tr>
                        <template x-for="c in columns" :key="c.key"><td><span class="sk-skeleton sk-skeleton-text" style="width:70%"></span></td></template>
                        @isset($actions)<td></td>@endisset
                    </tr>
                </template>
                <template x-for="row in rows" :key="row['{{ $key }}']">
                    <tr>
                        @isset($row)
                            {{ $row }}
                        @else
                            <template x-for="c in columns" :key="c.key">
                                <td :class="[c.align ? 'is-' + c.align : '', c.class || ''].join(' ')" x-html="cell(row, c)"></td>
                            </template>
                        @endisset
                        @isset($actions)<td class="is-actions">{{ $actions }}</td>@endisset
                    </tr>
                </template>
                <tr class="sk-table-empty" x-show="loaded && ! rows.length && ! error" x-cloak>
                    <td colspan="{{ $colspan }}">
                        @isset($empty){{ $empty }}@else
                            <x-sk::empty title="Tidak ada {{ $entity }}" description="Coba ubah kata kunci atau filter." />
                        @endisset
                    </td>
                </tr>
                <tr class="sk-table-empty" x-show="error" x-cloak>
                    <td colspan="{{ $colspan }}">
                        <x-sk::empty icon="warning" title="Data gagal dimuat">
                            <button type="button" class="sk-btn sk-btn-sm" x-on:click="fetch()"><x-sk::icon name="refresh" /> Coba lagi</button>
                        </x-sk::empty>
                    </td>
                </tr>
            </tbody>
        </table>
        <div class="sk-table-loading" x-show="loading && loaded" x-cloak><span class="sk-spinner"></span></div>
    </div>

    <div class="sk-table-footer" x-show="loaded" x-cloak>
        <div style="display:flex;align-items:center;gap:.75rem;flex-wrap:wrap">
            <span>Menampilkan <strong x-text="from"></strong>–<strong x-text="to"></strong> dari <strong x-text="meta.total.toLocaleString('id-ID')"></strong> {{ $entity }}</span>
            @if (count($perPageOptions) > 1)
                <select class="sk-select" x-on:change="setPerPage($event.target.value)" aria-label="Baris per halaman">
                    @foreach ($perPageOptions as $n)
                        <option value="{{ $n }}" :selected="meta.per_page == {{ $n }}">{{ $n }} / halaman</option>
                    @endforeach
                </select>
            @endif
        </div>
        <nav class="sk-pagination" aria-label="Paginasi" x-show="meta.last_page > 1">
            <button type="button" class="sk-page is-nav" x-on:click="go(meta.page - 1)" :disabled="meta.page <= 1" aria-label="Sebelumnya"><x-sk::icon name="arrow-left" /></button>
            <template x-for="(p, i) in pages" :key="i + '-' + p">
                <button type="button" class="sk-page" :class="{ 'is-active': p === meta.page, 'is-gap': p === '…' }" x-text="p" x-on:click="go(p)" :aria-current="p === meta.page ? 'page' : null"></button>
            </template>
            <button type="button" class="sk-page is-nav" x-on:click="go(meta.page + 1)" :disabled="meta.page >= meta.last_page" aria-label="Berikutnya"><x-sk::icon name="arrow-right" /></button>
        </nav>
    </div>
</div>
