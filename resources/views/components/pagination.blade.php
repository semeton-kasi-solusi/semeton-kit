{{--
  Footer tabel: "Menampilkan x–y dari z" + paginasi.
  <x-sk::pagination :paginator="$rows" entity="pegawai" />            (Blade: link biasa)
  <x-sk::pagination :paginator="$rows" entity="pegawai" livewire />   (Livewire: wire:click)
--}}
@props(['paginator', 'entity' => 'data', 'livewire' => false, 'perPageOptions' => null, 'perPageModel' => 'perPage'])
@php
    $isLength = $paginator instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
    $page = $paginator->currentPage();
    $last = $isLength ? $paginator->lastPage() : null;
    $pageName = $paginator->getPageName();
    $pages = [];
    if ($last) {
        if ($last <= 7) { $pages = range(1, $last); }
        else {
            $pages[] = 1;
            if ($page > 3) $pages[] = '…';
            for ($i = max(2, $page - 1); $i <= min($last - 1, $page + 1); $i++) $pages[] = $i;
            if ($page < $last - 2) $pages[] = '…';
            $pages[] = $last;
        }
    }
    $hasNext = $paginator->hasMorePages();
@endphp
<div {{ $attributes->class(['sk-table-footer']) }}>
    <div style="display:flex;align-items:center;gap:.75rem;flex-wrap:wrap">
        @if ($isLength)
            <span>Menampilkan <strong>{{ $paginator->firstItem() ?? 0 }}</strong>–<strong>{{ $paginator->lastItem() ?? 0 }}</strong> dari <strong>{{ number_format($paginator->total(), 0, ',', '.') }}</strong> {{ $entity }}</span>
        @endif
        @if ($livewire && $perPageOptions)
            <select class="sk-select" wire:model.live="{{ $perPageModel }}" aria-label="Baris per halaman">
                @foreach ($perPageOptions as $n)<option value="{{ $n }}">{{ $n }} / halaman</option>@endforeach
            </select>
        @endif
    </div>
    @if ($paginator->hasPages())
        <nav class="sk-pagination" aria-label="Paginasi">
            @if ($livewire)
                <button type="button" class="sk-page is-nav" wire:click="previousPage('{{ $pageName }}')" @disabled($paginator->onFirstPage()) aria-label="Sebelumnya"><x-sk::icon name="arrow-left" /></button>
                @foreach ($pages as $p)
                    @if ($p === '…')<span class="sk-page is-gap">…</span>
                    @else<button type="button" @class(['sk-page', 'is-active' => $p === $page]) wire:click="setPage({{ $p }}, '{{ $pageName }}')" @if($p === $page) aria-current="page" @endif>{{ $p }}</button>@endif
                @endforeach
                <button type="button" class="sk-page is-nav" wire:click="nextPage('{{ $pageName }}')" @disabled(! $hasNext) aria-label="Berikutnya"><x-sk::icon name="arrow-right" /></button>
            @else
                <a href="{{ $paginator->previousPageUrl() ?? '#' }}" @class(['sk-page is-nav', 'is-disabled' => $paginator->onFirstPage()]) aria-label="Sebelumnya"><x-sk::icon name="arrow-left" /></a>
                @foreach ($pages as $p)
                    @if ($p === '…')<span class="sk-page is-gap">…</span>
                    @else<a href="{{ $paginator->url($p) }}" @class(['sk-page', 'is-active' => $p === $page]) @if($p === $page) aria-current="page" @endif>{{ $p }}</a>@endif
                @endforeach
                <a href="{{ $paginator->nextPageUrl() ?? '#' }}" @class(['sk-page is-nav', 'is-disabled' => ! $hasNext]) aria-label="Berikutnya"><x-sk::icon name="arrow-right" /></a>
            @endif
        </nav>
    @endif
</div>
