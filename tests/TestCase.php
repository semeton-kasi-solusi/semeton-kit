<?php

namespace Semeton\Kit\Tests;

use Orchestra\Testbench\TestCase as Testbench;
use Semeton\Kit\SemetonKitServiceProvider;

abstract class TestCase extends Testbench
{
    protected function getPackageProviders($app): array
    {
        return [SemetonKitServiceProvider::class];
    }
}
