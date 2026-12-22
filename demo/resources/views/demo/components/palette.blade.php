<x-sk::card>
    <div class="grid gap-5">
        <div>
            <div class="sk-label mb-2">Palet (data-accent)</div>
            <div class="demo-row" x-data>
                @foreach (['petrol' => ['Petrol', '#0f5257', '#a0523a'], 'navy' => ['Navy', '#22375c', '#35757c'], 'cobalt' => ['Kobalt', '#2f3fa0', '#1f7573'], 'plum' => ['Plum', '#5f3a63', '#5a6b45'], 'maroon' => ['Marun', '#7a2e3a', '#3f5f78'], 'clay' => ['Terakota', '#984a30', '#24606a'], 'olive' => ['Zaitun', '#4d5a2a', '#8f4d2d'], 'graphite' => ['Grafit', '#2b2d33', '#3f55a8']] as $key => [$label, $hex, $hex2])
                    <button type="button" class="sk-btn" x-on:click="document.documentElement.dataset.accent = '{{ $key }}'; try { localStorage.setItem('sk-accent', '{{ $key }}') } catch (e) {}">
                        <span style="width:.875rem;height:.875rem;border-radius:9999px;background:linear-gradient(90deg, {{ $hex }} 50%, {{ $hex2 }} 50%)"></span>{{ $label }}
                    </button>
                @endforeach
            </div>
        </div>
        <div>
            <div class="sk-label mb-2">Warna</div>
            <div class="grid gap-2 md:grid-cols-5" style="grid-template-columns:repeat(auto-fill,minmax(9rem,1fr))">
                @foreach (['primary' => 'Primary', 'secondary' => 'Secondary', 'warning' => 'Warning', 'info' => 'Info', 'success' => 'Success', 'danger' => 'Danger'] as $k => $l)
                    <div class="rounded-lg overflow-hidden border">
                        <div style="height:2.5rem;background:var(--sk-{{ $k }})"></div>
                        <div style="padding:.5rem .625rem;background:var(--sk-{{ $k }}-soft);color:var(--sk-{{ $k }}-soft-fg);font-size:var(--sk-text-sm);font-weight:500">{{ $l }}</div>
                    </div>
                @endforeach
                <div class="rounded-lg overflow-hidden border">
                    <div style="height:2.5rem;background:var(--sk-disabled)"></div>
                    <div style="padding:.5rem .625rem;color:var(--sk-disabled-fg);font-size:var(--sk-text-sm);font-weight:500">Disabled</div>
                </div>
            </div>
        </div>
    </div>
</x-sk::card>
