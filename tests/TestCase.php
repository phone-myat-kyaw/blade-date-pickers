<?php

namespace PhoneMyatKyaw\BladeDatePickers\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use PhoneMyatKyaw\BladeDatePickers\BladeDatePickersServiceProvider;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app)
    {
        return [
            BladeDatePickersServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app)
    {
        // Define any default config overrides here if needed
        $app['config']->set('view.paths', [
            __DIR__ . '/../resources/views',
            resource_path('views'),
        ]);
    }
}
