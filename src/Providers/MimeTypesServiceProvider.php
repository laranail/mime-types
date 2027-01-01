<?php

declare(strict_types=1);

namespace Simtabi\Laranail\MimeTypes\Providers;

use Override;
use Simtabi\Laranail\Package\Tools\Package;
use Simtabi\Laranail\MimeTypes\MimeTypeRegistry;
use Simtabi\Laranail\MimeTypes\Console\LookupCommand;
use Simtabi\Laranail\MimeTypes\Http\Middleware\RequireToken;
use Simtabi\Laranail\Package\Tools\Providers\PackageServiceProvider;

/**
 * @internal Auto-discovered framework wiring; not part of the public API.
 */
final class MimeTypesServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('laranail/mime-types')
            ->setPublishTagId('mime-types')
            ->hasConfigFile('mime-types')
            ->hasCommand(LookupCommand::class)
            ->hasRoutesWhen('laranail.mime-types.http.enabled', 'api');
    }

    #[Override]
    public function packageRegistered(): void
    {
        $this->app->singleton(MimeTypeRegistry::class, static fn (): MimeTypeRegistry => MimeTypeRegistry::shared());
    }

    #[Override]
    public function packageBooted(): void
    {
        $this->app['router']->aliasMiddleware('laranail-mime-types', RequireToken::class);
    }
}
