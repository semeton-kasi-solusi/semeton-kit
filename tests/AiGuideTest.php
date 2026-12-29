<?php

namespace Semeton\Kit\Tests;

/** Menjaga panduan AI tetap sama dengan isi package. */
class AiGuideTest extends TestCase
{
    private const ROOT = __DIR__.'/..';
    private const SKILL = self::ROOT.'/resources/boost/skills/semeton-kit/SKILL.md';

    public function test_component_list_matches_the_component_files(): void
    {
        $actual = array_map(fn ($f) => basename($f, '.blade.php'), glob(self::ROOT.'/resources/views/components/*.blade.php'));

        $this->assertListed($actual, 'Daftar komponen');
    }

    public function test_icon_list_matches_the_icon_component(): void
    {
        preg_match_all("/'([a-z0-9-]+)' => '</", file_get_contents(self::ROOT.'/resources/views/components/icon.blade.php'), $m);

        $this->assertListed($m[1], 'Nama ikon');
    }

    public function test_package_paths_in_the_guides_exist(): void
    {
        $guides = file_get_contents(self::SKILL).file_get_contents(self::ROOT.'/resources/boost/guidelines/core.md');
        preg_match_all('#vendor/semeton/kit/([\w./-]+\.\w+)#', $guides, $m);

        $this->assertNotEmpty($m[1]);
        foreach (array_unique($m[1]) as $path) {
            $this->assertFileExists(self::ROOT.'/'.$path);
        }
    }

    /** Nama dalam `backtick` di bagian $heading harus sama persis dengan $actual. */
    private function assertListed(array $actual, string $heading): void
    {
        preg_match('/^## '.$heading.'\n(.*?)(?=^## |\z)/ms', file_get_contents(self::SKILL), $section);
        preg_match_all('/`([a-z0-9-]+)`/', $section[1] ?? '', $m);

        $this->assertEqualsCanonicalizing($actual, array_values(array_unique($m[1])), "Perbarui bagian \"{$heading}\" di SKILL.md.");
    }
}
