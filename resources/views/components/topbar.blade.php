{{--
  <x-sk::topbar>
      <x-sk::breadcrumb :items="[...]" />
      <x-slot:actions> ... </x-slot:actions>
  </x-sk::topbar>
--}}
@props(['toggle' => true])
<header {{ $attributes->class(['sk-topbar']) }}>
    @if ($toggle)
        <button type="button" class="sk-btn sk-btn-ghost sk-btn-sm sk-btn-icon" data-sk-sidebar-toggle aria-controls="sk-sidebar" aria-label="Buka/tutup menu">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M9 3v18"/></svg>
        </button>
        <span class="sk-topbar-sep"></span>
    @endif
    <div style="display:flex;align-items:center;gap:.5rem;min-width:0;flex:1">{{ $slot }}</div>
    @isset($actions)<div class="sk-topbar-actions">{{ $actions }}</div>@endisset
</header>
