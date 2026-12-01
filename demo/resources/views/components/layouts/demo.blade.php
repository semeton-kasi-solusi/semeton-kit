<!DOCTYPE html>
<html lang="id" data-accent="{{ request('accent', 'default') }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Semeton Kit' }} · Semeton Kit</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=inter:400,500,600,700">
    <script>
        // Terapkan tema sebelum render agar tidak berkedip.
        (function () { try { if (localStorage.getItem('sk-theme') === 'dark') document.documentElement.classList.add('dark'); var a = localStorage.getItem('sk-accent'); if (a) document.documentElement.dataset.accent = a; } catch (e) {} })();
    </script>
    @skStyles
    <style>
        .demo-header { position: sticky; top: 0; z-index: 20; background: color-mix(in oklab, var(--sk-bg) 85%, transparent); backdrop-filter: blur(8px); border-bottom: 1px solid var(--sk-border); }
        .demo-nav { overflow-x: auto; scrollbar-width: none; min-width: 0; }
        .demo-nav a { white-space: nowrap; padding: .375rem .625rem; border-radius: var(--sk-radius); color: var(--sk-muted); font-weight: 500; text-decoration: none; }
        .demo-nav a:hover { color: var(--sk-fg); background: var(--sk-surface-2); }
        .demo-nav a.is-active { color: var(--sk-fg); background: var(--sk-surface-2); }
        .demo-section { scroll-margin-top: 4.5rem; }
        .demo-h { font-size: 1rem; font-weight: 600; margin-bottom: .25rem; }
        .demo-p { color: var(--sk-muted); font-size: var(--sk-text-sm); margin-bottom: 1rem; }
        .demo-row { display: flex; flex-wrap: wrap; gap: .5rem; align-items: center; }
    </style>
</head>
<body>
    <header class="demo-header">
        <div class="max-w-6xl mx-auto px-4 flex items-center gap-3" style="height:3.5rem">
            <a href="{{ route('demo.components') }}" class="flex items-center gap-2 font-semibold shrink-0" style="text-decoration:none;color:inherit">
                <span class="sk-avatar sk-avatar-square" style="--s:1.75rem;background:var(--sk-primary);color:var(--sk-primary-fg);box-shadow:none">S</span>
                <span class="hidden sm:block">Semeton Kit</span>
            </a>
            <nav class="demo-nav flex items-center gap-1 text-sm">
                <a href="{{ route('demo.components') }}" @class(['is-active' => request()->routeIs('demo.components')])>Komponen</a>
                <a href="{{ route('demo.table') }}" @class(['is-active' => request()->routeIs('demo.table')])>Tabel API</a>
                <a href="{{ route('demo.blade-table') }}" @class(['is-active' => request()->routeIs('demo.blade-table')])>Tabel Blade</a>
                <a href="{{ route('demo.livewire') }}" @class(['is-active' => request()->routeIs('demo.livewire')])>Livewire</a>
            </nav>
            <div class="flex items-center gap-2 shrink-0" style="margin-left:auto" x-data="{ dark: document.documentElement.classList.contains('dark'), accent: document.documentElement.dataset.accent || 'default' }">
                <select class="sk-select sk-input-sm" style="width:auto" x-model="accent" x-on:change="document.documentElement.dataset.accent = accent; try { localStorage.setItem('sk-accent', accent) } catch (e) {}" aria-label="Warna aksen">
                    <option value="default">Netral</option><option value="slate">Slate</option><option value="steel">Biru Baja</option><option value="sage">Sage</option><option value="plum">Plum</option><option value="clay">Terakota</option>
                </select>
                <button type="button" class="sk-btn sk-btn-sm sk-btn-icon" aria-label="Ganti tema" x-on:click="dark = !dark; document.documentElement.classList.toggle('dark', dark); try { localStorage.setItem('sk-theme', dark ? 'dark' : 'light') } catch (e) {}">
                    <x-sk::icon name="moon" x-show="!dark" /><x-sk::icon name="sun" x-show="dark" x-cloak />
                </button>
            </div>
        </div>
    </header>
    <main class="max-w-6xl mx-auto px-4 py-8">
        {{ $slot }}
    </main>
    @skScripts
    <x-sk::toaster />
</body>
</html>
