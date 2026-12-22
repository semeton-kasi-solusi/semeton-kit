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

    public function test_card_types(): void
    {
        $plain = Blade::render('<x-sk::card title="A" class="x">isi</x-sk::card>');
        $this->assertStringContainsString('class="sk-card x"', $plain);
        $this->assertStringContainsString('<div class="sk-card-body">isi</div>', $plain);

        $link = Blade::render('<x-sk::card variant="soft" icon="users" image="/a.jpg" href="/x" title="A" />');
        foreach (['sk-card-soft', 'is-link', '<a href="/x" class="sk-card-link">A</a>', 'src="/a.jpg"', 'sk-card-icon'] as $text) {
            $this->assertStringContainsString($text, $link);
        }
        $this->assertStringNotContainsString('sk-card-body', $link);

        $this->assertMatchesRegularExpression('/<details[^>]*\sopen\s*>.*<summary.*<\/details>/s', Blade::render('<x-sk::card collapsible title="A">isi</x-sk::card>'));
        $this->assertDoesNotMatchRegularExpression('/<details[^>]*\sopen\s*>/', Blade::render('<x-sk::card collapsible :open="false" title="A">isi</x-sk::card>'));
    }

    public function test_stat_trend_tone(): void
    {
        $this->assertStringContainsString('is-good', Blade::render('<x-sk::stat label="A" value="0" delta="1%" trend="up" />'));
        $this->assertStringContainsString('is-bad', Blade::render('<x-sk::stat label="A" value="0" delta="1%" trend="up" inverse />'));
        $this->assertDoesNotMatchRegularExpression('/is-(good|bad)/', Blade::render('<x-sk::stat label="A" value="0" delta="0%" />'));
    }

    public function test_list(): void
    {
        $html = Blade::render('<x-sk::list ordered><x-sk::list-item title="Satu" href="/x" icon="user" /><x-sk::list-item title="Dua" avatar="Budi" href="/y"><x-slot:actions>AKSI</x-slot:actions></x-sk::list-item></x-sk::list>');

        foreach (['<ol role="list"', 'href="/x" class="sk-list-link"', 'sk-card-icon', 'sk-avatar', 'AKSI'] as $text) {
            $this->assertStringContainsString($text, $html);
        }
        $this->assertSame(1, substr_count($html, 'sk-list-chev'));
    }

    public function test_description_list_escapes_values_and_marks_empty_ones(): void
    {
        $html = Blade::render('<x-sk::description-list :items="$items" />', ['items' => ['A' => '<i>', 'B' => null, 'C' => 0]]);

        $this->assertStringContainsString('<dt>A</dt><dd>&lt;i&gt;</dd>', $html);
        $this->assertStringContainsString('<dt>B</dt><dd>—</dd>', $html);
        $this->assertStringContainsString('<dt>C</dt><dd>0</dd>', $html);
    }

    public function test_typography(): void
    {
        $this->assertStringContainsString('<h2 class="sk-heading sk-h4">A</h2>', Blade::render('<x-sk::heading level="2" size="4">A</x-sk::heading>'));
        $this->assertStringContainsString('<span class="sk-text sk-text-sm is-muted">A</span>', Blade::render('<x-sk::text as="span" size="sm" tone="muted">A</x-sk::text>'));
        $this->assertStringContainsString('rel="noopener noreferrer"', Blade::render('<x-sk::link href="/a" external>A</x-sk::link>'));
        $this->assertStringContainsString('<div class="sk-prose"><p>A</p></div>', Blade::render('<x-sk::prose><p>A</p></x-sk::prose>'));
    }

    public function test_choice_variants(): void
    {
        $this->assertStringContainsString('class="sk-check"', Blade::render('<x-sk::checkbox name="a" label="A" />'));
        $this->assertStringContainsString('class="sk-check is-soft"', Blade::render('<x-sk::checkbox name="a" label="A" variant="soft" />'));
        $this->assertStringContainsString('class="sk-check is-outline"', Blade::render('<x-sk::radio name="a" value="1" label="A" variant="outline" />'));
        $this->assertStringContainsString('class="sk-check"', Blade::render('<x-sk::switch name="a" label="A" variant="card" />'));

        $html = Blade::render('<x-sk::choice-group name="a" variant="segment" :options="$o" value="x" />', ['o' => ['x' => 'X', 'y' => ['label' => 'Y', 'disabled' => true]]]);
        $this->assertStringContainsString('class="sk-choice-group is-segment"', $html);
        $this->assertSame(2, substr_count($html, 'class="sk-check is-segment"'));
        $this->assertSame(1, preg_match_all('/<input[^>]*value="y"[^>]*\sdisabled/s', $html));
        $this->assertSame(1, preg_match_all('/\sdisabled/', $html));
    }

    public function test_input_variant(): void
    {
        foreach (['input', 'textarea', 'select', 'datepicker'] as $name) {
            $this->assertStringContainsString('data-input="pill"', Blade::render("<x-sk::{$name} name=\"a\" variant=\"pill\" />"));
            $this->assertStringNotContainsString('data-input', Blade::render("<x-sk::{$name} name=\"a\" />"));
        }
    }

    public function test_number(): void
    {
        $html = Blade::render('<x-sk::number name="n" value="0" min="0" max="30" suffix="hari" disabled />');
        foreach (['class="sk-number"', 'value="0"', 'min="0"', 'max="30"', 'step="1"', 'inputmode="numeric"', 'sk-number-steps', '>hari</span>', 'disabled="disabled"'] as $text) {
            $this->assertStringContainsString($text, $html);
        }

        $this->assertSame(2, substr_count(Blade::render('<x-sk::number name="n" variant="sides" />'), '<button'));
        $this->assertStringContainsString('class="sk-number is-round is-sm"', Blade::render('<x-sk::number name="n" variant="round" size="sm" />'));

        $plain = Blade::render('<x-sk::number name="n" variant="plain" step="0.5" wire:model="jumlah" />');
        $this->assertStringNotContainsString('<button', $plain);
        $this->assertStringNotContainsString('x-data', $plain);
        $this->assertStringContainsString('inputmode="decimal"', $plain);
        $this->assertStringContainsString('wire:model="jumlah"', $plain);
    }

    public function test_filter_ignores_array_input(): void
    {
        $this->app->instance('request', Request::create('/', 'GET', ['filter' => ['status' => ['a']]]));

        $html = Blade::render('<x-sk::filter label="Status" name="filter[status]" :options="[\'a\' => \'Aktif\']" />');

        $this->assertStringContainsString('Semua', $html);
    }
}
