{{-- Profil di bawah sidebar; isi slot dengan <x-sk::menu-item> untuk menu akun. --}}
@props(['name', 'sub' => null, 'avatar' => null])
<x-sk::dropdown class="w-full" style="display:flex">
    <x-slot:trigger>
        <span class="sk-user" style="width:100%" role="button" tabindex="0" aria-label="Menu akun {{ $name }}">
            <x-sk::avatar :src="$avatar" :name="$name" size="sm" style="--s:1.75rem" />
            <span class="sk-user-meta"><span class="sk-user-name">{{ $name }}</span>@if($sub)<span class="sk-user-sub">{{ $sub }}</span>@endif</span>
            <x-sk::icon name="chevrons-up-down" class="sk-collapse-hide" style="width:.875rem;height:.875rem;color:var(--sk-subtle)" />
        </span>
    </x-slot:trigger>
    {{ $slot }}
</x-sk::dropdown>
