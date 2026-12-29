<?php

namespace Semeton\Kit\Tests;

use Illuminate\Support\Facades\File;

class InstallCommandTest extends TestCase
{
    private string $project;
    private string $assets;

    protected function setUp(): void
    {
        parent::setUp();

        $this->assets = public_path('vendor/semeton-kit');
        $this->project = sys_get_temp_dir().'/sk-install-'.uniqid();
        File::makeDirectory($this->project);
        $this->app->setBasePath($this->project);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->project);
        File::deleteDirectory($this->assets);

        parent::tearDown();
    }

    public function test_new_project_gets_assets_and_agents_file(): void
    {
        $this->artisan('semeton-kit:install')->assertSuccessful();

        $this->assertFileExists($this->assets.'/semeton-kit.css');
        $this->assertStringContainsString('SKILL.md', file_get_contents($this->project.'/AGENTS.md'));
        $this->assertFileDoesNotExist($this->project.'/CLAUDE.md');
    }

    public function test_existing_content_is_kept_and_rerun_changes_nothing(): void
    {
        file_put_contents($this->project.'/CLAUDE.md', "# Aturan project\n\nPakai \$1 dan \\0.\n");

        $this->artisan('semeton-kit:install')->assertSuccessful();
        $first = file_get_contents($this->project.'/CLAUDE.md');
        $this->artisan('semeton-kit:install')->assertSuccessful();

        $this->assertStringStartsWith("# Aturan project\n\nPakai \$1 dan \\0.\n\n<semeton-kit-guidelines>", $first);
        $this->assertSame($first, file_get_contents($this->project.'/CLAUDE.md'));
    }

    public function test_outdated_block_is_replaced_in_place(): void
    {
        file_put_contents($this->project.'/AGENTS.md', "atas\n<semeton-kit-guidelines>\nlama\n</semeton-kit-guidelines>\nbawah\n");

        $this->artisan('semeton-kit:install')->assertSuccessful();
        $new = file_get_contents($this->project.'/AGENTS.md');

        $this->assertStringNotContainsString('lama', $new);
        $this->assertStringStartsWith("atas\n", $new);
        $this->assertStringEndsWith("\nbawah\n", $new);
        $this->assertSame(1, substr_count($new, '<semeton-kit-guidelines>'));
    }
}
