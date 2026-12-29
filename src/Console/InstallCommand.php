<?php

namespace Semeton\Kit\Console;

use Illuminate\Console\Command;

/**
 * Satu perintah untuk pemasangan baru maupun pembaruan; aman dijalankan berulang.
 * Panduan yang ditulis hanya menunjuk ke file di vendor, jadi isinya ikut versi package.
 */
class InstallCommand extends Command
{
    protected $signature = 'semeton-kit:install';

    protected $description = 'Publikasikan aset Semeton Kit dan pasang panduan untuk AI agent';

    /** AGENTS.md dibuat bila belum ada; file lain hanya diisi bila sudah ada di project. */
    private const FILES = ['AGENTS.md', 'CLAUDE.md', 'GEMINI.md', '.github/copilot-instructions.md'];

    public function handle(): int
    {
        $this->call('vendor:publish', ['--tag' => 'semeton-kit-assets', '--force' => true]);

        $block = "<semeton-kit-guidelines>\n"
            .trim(file_get_contents(__DIR__.'/../../resources/boost/guidelines/core.md'))
            ."\n</semeton-kit-guidelines>";

        foreach (self::FILES as $file) {
            $path = base_path($file);
            if (! is_file($path) && $file !== 'AGENTS.md') {
                continue;
            }

            $old = is_file($path) ? file_get_contents($path) : '';
            $new = preg_replace_callback('#<semeton-kit-guidelines>.*?</semeton-kit-guidelines>#s', fn () => $block, $old, 1, $found);
            if (! $found) {
                $new = ltrim(rtrim($old)."\n\n".$block."\n");
            }

            if ($new === $old) {
                $this->line("Panduan AI di {$file} sudah terbaru.");
            } elseif (file_put_contents($path, $new) === false) {
                $this->error("Gagal menulis {$file}.");

                return self::FAILURE;
            } else {
                $this->info("Panduan AI ditulis ke {$file}.");
            }
        }

        return self::SUCCESS;
    }
}
