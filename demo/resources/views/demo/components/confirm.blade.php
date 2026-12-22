<x-sk::card>
    <div class="demo-row">
        <x-sk::button x-data x-on:click="if (await $skConfirm({ title: 'Kirim laporan?', message: 'Laporan akan dikirim ke atasan.' })) SK.toast.success('Laporan terkirim')">Konfirmasi</x-sk::button>
        <x-sk::button variant="danger" icon="trash" data-sk-confirm="Hapus data ini?" data-sk-confirm-message="Data yang dihapus tidak bisa dikembalikan." x-data x-on:click="SK.toast.success('Dihapus')">Hapus (data-sk-confirm)</x-sk::button>
    </div>
</x-sk::card>
