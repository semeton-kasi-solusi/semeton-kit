{{--
  <x-sk::list-item title="Baiq Nadia" description="UX Researcher" avatar="Baiq Nadia" meta="2 menit lalu" :href="route('x')" />
  Kiri: icon (+ icon-variant), avatar (nama) + avatar-src, atau slot leading. Kanan: meta dan slot actions.
  href: seluruh baris bisa diklik (butuh title); tombol di slot actions tetap terpisah.
--}}
@props(['title' => null, 'description' => null, 'icon' => null, 'iconVariant' => 'primary', 'avatar' => null, 'avatarSrc' => null, 'meta' => null, 'href' => null, 'active' => false])
<li {{ $attributes->class(['sk-list-item', 'is-link' => $href && $title, 'is-active' => $active]) }}>
    @if (isset($leading))
        {{ $leading }}
    @elseif ($avatar || $avatarSrc)
        <x-sk::avatar :name="$avatar" :src="$avatarSrc" />
    @elseif ($icon)
        <span class="sk-card-icon is-{{ $iconVariant }}"><x-sk::icon :name="$icon" /></span>
    @endif
    <div class="sk-list-content">
        @if ($title)<div class="sk-list-title">@if ($href)<a href="{{ $href }}" class="sk-list-link" @if($active) aria-current="true" @endif>{{ $title }}</a>@else{{ $title }}@endif</div>@endif
        @if ($description)<div class="sk-list-desc">{{ $description }}</div>@endif
        {{ $slot }}
    </div>
    @if ($meta)<div class="sk-list-meta">{{ $meta }}</div>@endif
    @if (isset($actions))
        <div class="sk-list-actions">{{ $actions }}</div>
    @elseif ($href && $title)
        <x-sk::icon name="chevron-right" class="sk-list-chev" />
    @endif
</li>
