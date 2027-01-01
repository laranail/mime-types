<?php

declare(strict_types=1);

namespace Simtabi\Laranail\MimeTypes\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Simtabi\Laranail\Console\Providers\ConsoleServiceProvider;
use Simtabi\Laranail\MimeTypes\Providers\MimeTypesServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [ConsoleServiceProvider::class, MimeTypesServiceProvider::class];
    }
}
