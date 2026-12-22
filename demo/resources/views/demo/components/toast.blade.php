<x-sk::card>
    <div class="demo-row">
        <x-sk::button x-data x-on:click="SK.toast.success('Perubahan tersimpan.')">Toast sukses</x-sk::button>
        <x-sk::button x-data x-on:click="SK.toast.error({ title: 'Gagal', message: 'Koneksi ke server terputus.' })">Toast error</x-sk::button>
        <x-sk::button x-data x-on:click="SK.toast.warning('Kuota penyimpanan hampir penuh.')">Toast peringatan</x-sk::button>
        <x-sk::button x-data x-on:click="SK.toast.info({ title: 'Info', message: 'Versi baru tersedia.', duration: 0 })">Toast menetap</x-sk::button>
    </div>
</x-sk::card>
