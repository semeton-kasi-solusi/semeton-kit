<?php

namespace Semeton\Kit\Tests;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;

class ComponentTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        View::share('errors', new ViewErrorBag);
    }

    public function test_main_components_render(): void
    {
        $html = Blade::render(<<<'BLADE'
            @skStyles
            <x-sk::app>
                <x-slot:sidebar>
                    <x-sk::sidebar brand="Merek"><x-sk::nav label="Utama"><x-sk::nav-item href="/" icon="home" label="Dasbor" /></x-sk::nav></x-sk::sidebar>
                </x-slot:sidebar>
                <x-slot:topbar><x-sk::topbar><x-sk::breadcrumb :items="[['label' => 'Remah']]" /></x-sk::topbar></x-slot:topbar>
                <x-sk::page-header title="Judul" />
                <x-sk::input name="nama" label="Nama" />
                <x-sk::select name="kota" :options="[1 => 'Mataram']" />
                <x-sk::datepicker name="tanggal" />
                <x-sk::upload name="berkas" />
                <x-sk::datatable url="/data" :columns="[['key' => 'n', 'label' => 'Kolom']]" />
                <x-sk::tabs :tabs="['a' => 'Tab A']"><x-sk::tab-panel name="a">Isi A</x-sk::tab-panel></x-sk::tabs>
            </x-sk::app>
            @skScripts
            <x-sk::toaster />
            BLADE);

        foreach (['Merek', 'Dasbor', 'Remah', 'Judul', 'name="nama"', 'Mataram', 'Tab A', 'Isi A', 'semeton-kit.css', 'semeton-kit.js'] as $text) {
            $this->assertStringContainsString($text, $html);
        }
    }

    public function test_filter_ignores_array_input(): void
    {
        $this->app->instance('request', Request::create('/', 'GET', ['filter' => ['status' => ['a']]]));

        $html = Blade::render('<x-sk::filter label="Status" name="filter[status]" :options="[\'a\' => \'Aktif\']" />');

        $this->assertStringContainsString('Semua', $html);
    }
}
