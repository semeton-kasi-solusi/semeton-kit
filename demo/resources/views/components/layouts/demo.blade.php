@props(['title' => null, 'breadcrumb' => []])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Semeton Kit' }} · Semeton Kit</title>
    <script>
        // Terapkan tema sebelum render agar tidak berkedip.
        (function () { try { if (localStorage.getItem('sk-theme') === 'dark') document.documentElement.classList.add('dark'); var a = localStorage.getItem('sk-accent'); if (a) document.documentElement.dataset.accent = a; var b = localStorage.getItem('sk-button'); if (b) document.documentElement.dataset.button = b; var i = localStorage.getItem('sk-input'); if (i) document.documentElement.dataset.input = i; } catch (e) {} })();
    </script>
    @skStyles
    <style>
        .demo-section { scroll-margin-top: 4.5rem; }
        .demo-p { color: var(--sk-muted); font-size: var(--sk-text-sm); margin-bottom: 1rem; }
        .demo-row { display: flex; flex-wrap: wrap; gap: .5rem; align-items: center; }
    </style>
</head>
<body>
    <x-sk::app>
        <x-slot:sidebar>
            <x-sk::sidebar brand="Semeton Kit" :href="route('demo.components')">
                <x-sk::nav label="Panduan">
                    <x-sk::nav-item icon="layers" label="Komponen" :match="['demo.components', 'demo.component']">
                        <x-sk::nav-item :href="route('demo.components')" label="Semua komponen" match="demo.components" />
                        @foreach (collect(config('components'))->collapse() as $slug => [$label])
                            <x-sk::nav-item :href="route('demo.component', $slug)" :label="$label" />
                        @endforeach
                    </x-sk::nav-item>
                    <x-sk::nav-item :href="route('demo.navigation')" icon="compass" label="Navigasi" match="demo.navigation" />
                </x-sk::nav>
                <x-sk::nav label="Data">
                    <x-sk::nav-item icon="table" label="Tabel" :match="['demo.table', 'demo.blade-table', 'demo.livewire']">
                        <x-sk::nav-item :href="route('demo.table')" label="Tabel API" match="demo.table" />
                        <x-sk::nav-item :href="route('demo.blade-table')" label="Tabel Blade" match="demo.blade-table" />
                        <x-sk::nav-item :href="route('demo.livewire')" label="Livewire" match="demo.livewire" />
                    </x-sk::nav-item>
                    <x-sk::nav-item href="#" icon="users" label="Pegawai" badge="248" />
                    <x-sk::nav-item href="#" icon="chart" label="Laporan" />
                </x-sk::nav>
                <x-sk::nav label="Sistem">
                    <x-sk::nav-item href="#" icon="bell" label="Notifikasi" badge="3" badge-variant="danger" />
                    <x-sk::nav-item icon="settings" label="Pengaturan">
                        <x-sk::nav-item href="#" label="Profil instansi" />
                        <x-sk::nav-item href="#" label="Hak akses" />
                    </x-sk::nav-item>
                </x-sk::nav>
                <x-slot:footer>
                    <x-sk::sidebar-user name="Admin Semeton" sub="admin@contoh.test">
                        <x-sk::menu-item icon="user">Profil saya</x-sk::menu-item>
                        <x-sk::menu-item icon="settings">Pengaturan akun</x-sk::menu-item>
                        <x-sk::menu-separator />
                        <x-sk::menu-item icon="log-out" danger>Keluar</x-sk::menu-item>
                    </x-sk::sidebar-user>
                </x-slot:footer>
            </x-sk::sidebar>
        </x-slot:sidebar>

        <x-slot:topbar>
            <x-sk::topbar>
                <x-sk::breadcrumb :items="$breadcrumb ?: [['label' => $title ?? 'Beranda']]" />
                <x-slot:actions>
                    <div x-data="{ dark: document.documentElement.classList.contains('dark'), accent: document.documentElement.dataset.accent || 'petrol', button: document.documentElement.dataset.button || 'squircle', input: document.documentElement.dataset.input || 'line' }" class="flex items-center gap-2">
                        <select class="sk-select sk-input-sm sk-desktop-only" style="width:auto" x-model="accent" x-on:change="document.documentElement.dataset.accent = accent; try { localStorage.setItem('sk-accent', accent) } catch (e) {}" aria-label="Palet warna">
                            <option value="petrol">Petrol</option><option value="navy">Navy</option><option value="cobalt">Kobalt</option><option value="plum">Plum</option><option value="maroon">Marun</option><option value="clay">Terakota</option><option value="olive">Zaitun</option><option value="graphite">Grafit</option>
                        </select>
                        <select class="sk-select sk-input-sm sk-desktop-only" style="width:auto" x-model="button" x-on:change="document.documentElement.dataset.button = button; try { localStorage.setItem('sk-button', button) } catch (e) {}" aria-label="Gaya tombol">
                            <option value="squircle">Squircle</option><option value="squircle-outline">Squircle outline</option><option value="pill">Pill</option><option value="pill-outline">Pill outline</option>
                        </select>
                        <select class="sk-select sk-input-sm sk-desktop-only" style="width:auto" x-model="input" x-on:change="document.documentElement.dataset.input = input; try { localStorage.setItem('sk-input', input) } catch (e) {}" aria-label="Gaya input">
                            <option value="line">Input garis</option><option value="pill">Input pill</option>
                        </select>
                        <button type="button" class="sk-btn sk-btn-ghost sk-btn-sm sk-btn-icon" aria-label="Ganti tema" x-on:click="dark = !dark; document.documentElement.classList.toggle('dark', dark); try { localStorage.setItem('sk-theme', dark ? 'dark' : 'light') } catch (e) {}">
                            <x-sk::icon name="moon" x-show="!dark" /><x-sk::icon name="sun" x-show="dark" x-cloak />
                        </button>
                        <button type="button" class="sk-btn sk-btn-ghost sk-btn-sm sk-btn-icon" aria-label="Notifikasi" style="position:relative" x-on:click="SK.toast.info('3 notifikasi baru')">
                            <x-sk::icon name="bell" /><span style="position:absolute;top:.375rem;right:.375rem;width:.375rem;height:.375rem;border-radius:9999px;background:var(--sk-danger)"></span>
                        </button>
                    </div>
                </x-slot:actions>
            </x-sk::topbar>
        </x-slot:topbar>

        {{ $slot }}
    </x-sk::app>
    <script>document.querySelector('.sk-nav-sub .is-active')?.scrollIntoView({ block: 'center' });</script>
    @skScripts
    <x-sk::toaster />
</body>
</html>
