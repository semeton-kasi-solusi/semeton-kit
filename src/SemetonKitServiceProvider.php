<?php

namespace Semeton\Kit;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Semeton\Kit\Console\InstallCommand;
use Semeton\Kit\Http\Controllers\PreviewController;

class SemetonKitServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/semeton-kit.php', 'semeton-kit');
    }

    public function boot(): void
    {
        $views = __DIR__.'/../resources/views';

        // View hasil publish (--tag=semeton-kit-views) didahulukan agar app bisa meng-override komponen.
        foreach ((array) config('view.paths') as $path) {
            if (is_dir($override = $path.'/vendor/sk/components')) {
                Blade::anonymousComponentPath($override, 'sk');
            }
        }
        // <x-sk::button>, <x-sk::input>, ...
        Blade::anonymousComponentPath($views.'/components', 'sk');
        // view('sk::pagination'), dll.
        $this->loadViewsFrom($views, 'sk');

        Blade::directive('skStyles', fn () => '<?php echo \Semeton\Kit\SemetonKit::styles(); ?>');
        Blade::directive('skScripts', fn ($expr) => "<?php echo \Semeton\Kit\SemetonKit::scripts({$this->orNull($expr)}); ?>");

        if (config('semeton-kit.preview.enabled')) {
            Route::middleware(config('semeton-kit.preview.middleware'))
                ->get(config('semeton-kit.preview.route'), PreviewController::class)
                ->name('semeton-kit.preview');
        }

        if ($this->app->runningInConsole()) {
            $this->commands([InstallCommand::class]);
            $this->publishes([__DIR__.'/../dist' => public_path(config('semeton-kit.asset_path', 'vendor/semeton-kit'))], ['semeton-kit-assets', 'laravel-assets']);
            $this->publishes([__DIR__.'/../config/semeton-kit.php' => config_path('semeton-kit.php')], 'semeton-kit-config');
            $this->publishes([$views => resource_path('views/vendor/sk')], 'semeton-kit-views');
        }
    }

    private function orNull(?string $expr): string
    {
        return trim((string) $expr) === '' ? 'null' : $expr;
    }
}
