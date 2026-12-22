<?php

namespace Semeton\Kit\Tests;

use Illuminate\Support\Facades\Storage;
use Semeton\Kit\SemetonKit;

class PreviewTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::disk('local')->put('a.txt', 'hai');
        Storage::disk('local')->put('a.html', '<b>hai</b>');
    }

    public function test_safe_types_are_inline_and_others_are_downloaded(): void
    {
        $inline = $this->get(SemetonKit::previewUrl('a.txt', 'local'))->assertOk();
        $this->assertStringStartsWith('inline', $inline->headers->get('Content-Disposition'));

        $download = $this->get(SemetonKit::previewUrl('a.html', 'local'))->assertOk();
        $this->assertStringStartsWith('attachment', $download->headers->get('Content-Disposition'));
    }

    public function test_tampered_and_expired_urls_are_rejected(): void
    {
        $url = SemetonKit::previewUrl('a.txt', 'local');

        $this->get($url.'x')->assertForbidden();
        $this->travel(31)->minutes();
        $this->get($url)->assertForbidden();
    }
}
