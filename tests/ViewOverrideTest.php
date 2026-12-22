<?php

namespace Semeton\Kit\Tests;

use Illuminate\Support\Facades\Blade;

class ViewOverrideTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        $app['config']->set('view.paths', [__DIR__.'/Fixtures/views']);
    }

    public function test_published_component_overrides_the_package_component(): void
    {
        $this->assertStringContainsString('OVERRIDE: x', Blade::render('<x-sk::badge>x</x-sk::badge>'));
    }

    public function test_other_components_fall_back_to_the_package(): void
    {
        $this->assertStringContainsString('sk-btn', Blade::render('<x-sk::button>x</x-sk::button>'));
    }
}
