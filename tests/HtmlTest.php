<?php

namespace Semeton\Kit\Tests;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;
use Semeton\Kit\Support\Html;

class HtmlTest extends TestCase
{
    public function test_keeps_allowed_markup(): void
    {
        foreach ([
            '<h2>Judul</h2><p>Teks <strong>tebal</strong> &amp; <em>miring</em><br>baris</p>',
            '<ul><li>Satu<ol><li>Dua</li></ol></li></ul><blockquote><p>Kutip</p></blockquote>',
            '<p><a href="https://contoh.test/a?b=1&amp;c=2#d">x</a> <a href="/lokal">y</a> <a href="mailto:a@b.test">z</a></p>',
            '<p>Aksara é 日本 😀</p>',
        ] as $html) {
            $this->assertSame($html, Html::clean($html));
            $this->assertSame($html, Html::clean(Html::clean($html)));
        }
        $this->assertSame('', Html::clean(null));
        $this->assertSame('', Html::clean('  '));
    }

    public function test_removes_dangerous_markup(): void
    {
        foreach ([
            '<script>alert(1)</script>', '<p onclick="alert(1)" style="color:red" class="x">a</p>', '<img src=x onerror=alert(1)>',
            '<img src="javascript:alert(1)">', '<img src="data:image/svg+xml,<svg onload=alert(1)>">', '<svg><script>alert(1)</script></svg>',
            '<svg/onload=alert(1)>', '<iframe src="javascript:alert(1)"></iframe>', '<a href="javascript:alert(1)">a</a>',
            '<a href=" JaVa&#10;Script:alert(1)">a</a>', '<a href="java&#09;script:alert(1)">a</a>', '<a href="&#1;javascript:alert(1)">a</a>',
            '<a href="vbscript:x">a</a>', '<a href="data:text/html,<script>alert(1)</script>">a</a>', '<math><mtext><style><img src=x onerror=alert(1)></style></mtext></math>',
            '<noscript><p title="</noscript><img src=x onerror=alert(1)>"></noscript>', '<!--><img src=x onerror=alert(1)>-->', '<style><!--</style><script>alert(1)</script>-->',
            "<scr\0ipt>alert(1)</scr\0ipt>", '<form action="javascript:alert(1)"><button formaction="javascript:alert(1)">x</button></form>', '<base href="javascript:alert(1)//">',
            '<a href="https://a.test/&quot; onmouseover=&quot;alert(1)">a</a>', '<xmp><script>alert(1)</script></xmp>',
        ] as $html) {
            $clean = Html::clean($html);
            // Semua tag yang tersisa harus persis berbentuk <tag> atau <tag atribut-yang-diizinkan="aman">.
            $rest = preg_replace('/<\/?(?:p|br|a|img)(?: (?:href|src|alt)="(?!\s*(?:javascript|vbscript|data):)[^"<>]*")*>/', '', $clean);
            $this->assertStringNotContainsString('<', $rest, $html.' => '.$clean);
        }
        $this->assertSame('&lt;script&gt;', Html::clean('&lt;script&gt;'));
    }

    public function test_deep_nesting_does_not_crash(): void
    {
        $this->assertIsString(Html::clean(str_repeat('<blockquote>', 5000).'x'));
    }

    public function test_text(): void
    {
        $this->assertSame('Judul Isi & lagi satu dua', Html::text('<h2>Judul</h2><p>Isi &amp; lagi</p><ul><li>satu</li><li>dua</li></ul><script>x</script>'));
        $this->assertSame('a < b', Html::text('<p>a &lt; b</p>'));
    }

    public function test_prose_and_editor(): void
    {
        View::share('errors', new ViewErrorBag);
        $this->assertStringContainsString('<div class="sk-prose"><p>a</p></div>', Blade::render('<x-sk::prose :html="$h" />', ['h' => '<p onclick="x">a</p><script>1</script>']));

        $html = Blade::render('<x-sk::editor name="isi" label="Isi" :value="$v" :toolbar="[\'bold\', \'|\', \'link\', \'ngawur\']" required />', ['v' => '</textarea><script>alert(1)</script>']);
        $this->assertStringContainsString('name="isi"', $html);
        $this->assertStringContainsString('&lt;/textarea&gt;&lt;script&gt;', $html);
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertSame(2, substr_count($html, 'class="sk-editor-btn"'));
        $this->assertStringContainsString('contenteditable="true"', $html);
        $this->assertStringContainsString('contenteditable="false"', Blade::render('<x-sk::editor name="isi" disabled />'));
        $this->assertStringContainsString('wire:model="isi"', Blade::render('<x-sk::editor wire:model="isi" />'));
    }
}
