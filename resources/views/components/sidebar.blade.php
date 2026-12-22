{{--
  <x-sk::sidebar brand="Semeton" :href="route('home')" logo="S">
      <x-sk::nav label="Utama"> <x-sk::nav-item ... /> </x-sk::nav>
      <x-slot:footer> <x-sk::sidebar-user name="..." sub="..." /> </x-slot:footer>
  </x-sk::sidebar>
--}}
@props(['brand' => null, 'href' => '/', 'logo' => null, 'label' => 'Navigasi utama'])
<aside {{ $attributes->class(['sk-sidebar']) }} id="sk-sidebar" aria-label="{{ $label }}">
    <div class="sk-sidebar-header">
        @isset($header)
            {{ $header }}
        @else
            <a href="{{ $href }}" class="sk-brand">
                <span class="sk-brand-mark">{{ $logo ?? mb_strtoupper(mb_substr((string) $brand, 0, 1)) }}</span>
                <span class="sk-brand-text">{{ $brand }}</span>
            </a>
        @endisset
        <button type="button" class="sk-btn sk-btn-ghost sk-btn-sm sk-btn-icon sk-drawer-only" style="margin-left:auto" data-sk-drawer-close aria-label="Tutup menu">
            <x-sk::icon name="x" />
        </button>
    </div>
    <div class="sk-sidebar-body">{{ $slot }}</div>
    @isset($footer)<div class="sk-sidebar-footer">{{ $footer }}</div>@endisset
</aside>
