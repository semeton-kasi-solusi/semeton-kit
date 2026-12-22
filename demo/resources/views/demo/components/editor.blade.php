@php($contoh = '<h2>Libur akhir tahun</h2><p>Kantor tutup pada <strong>25 Desember</strong>. Baca <a href="https://contoh.test">ketentuan cuti</a> sebelum mengajukan.</p><ul><li>Isi formulir cuti</li><li>Minta persetujuan atasan</li></ul>')
<x-sk::card>
    <div class="grid gap-4" x-data="{ html: @js($contoh) }" x-on:input="if ($event.target.name === 'body') html = $event.target.value">
        <x-sk::editor label="Isi pengumuman" name="body" :value="$contoh" placeholder="Tulis pengumuman…" />
        <div>
            <div class="sk-label mb-2">HTML yang dikirim</div>
            <pre style="padding:.75rem;border-radius:.5rem;background:var(--sk-surface-2);font-size:var(--sk-text-xs);white-space:pre-wrap;overflow-wrap:anywhere" x-text="html"></pre>
        </div>
    </div>
</x-sk::card>
<x-sk::card title="Toolbar ringkas & status">
    <div class="sk-form-grid" style="--cols:2">
        <x-sk::editor label="Toolbar ringkas" name="e_short" min-height="6rem" :toolbar="['bold', 'italic', '|', 'ul', 'link']" placeholder="Catatan…" />
        <x-sk::editor label="Error" name="e_err" min-height="6rem" :toolbar="['bold', 'italic']" error="Isi wajib diisi." />
        <x-sk::editor label="Nonaktif" name="e_off" min-height="6rem" :toolbar="['bold', 'italic']" value="<p>Tidak bisa diubah.</p>" disabled />
    </div>
</x-sk::card>
