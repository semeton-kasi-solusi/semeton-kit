{{--
  Shell aplikasi: sidebar + topbar + konten.
  <x-sk::app>
      <x-slot:sidebar> <x-sk::sidebar>...</x-sk::sidebar> </x-slot:sidebar>
      <x-slot:topbar>  <x-sk::topbar>...</x-sk::topbar>  </x-slot:topbar>
      ...konten...
  </x-sk::app>
--}}
@props(['maxWidth' => null])
<div {{ $attributes->class(['sk-app']) }} @if($maxWidth) style="--sk-content-max: {{ $maxWidth }}" @endif>
    <a href="#sk-main" class="sk-skip-link">Lewati ke konten</a>
    {{ $sidebar ?? '' }}
    <div class="sk-sidebar-backdrop" data-sk-drawer-close aria-hidden="true"></div>
    <div class="sk-app-main">
        {{ $topbar ?? '' }}
        <main id="sk-main" class="sk-app-content" tabindex="-1">{{ $slot }}</main>
    </div>
</div>
