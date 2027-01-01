<?php

declare(strict_types=1);

namespace Simtabi\Laranail\MimeTypes\Console;

use Simtabi\Laranail\MimeTypes\MimeTypeRegistry;
use Simtabi\Laranail\Console\Tools\Commands\Command;
use Simtabi\Laranail\Console\Tools\Commands\Concerns\SupportsNamespacedNames;

final class LookupCommand extends Command
{
    use SupportsNamespacedNames;

    protected $signature = 'laranail::mime-types.lookup {value : A media type (image/png) or an extension (png)}';

    protected $description = 'Look up a media type or a file extension';

    public function handle(MimeTypeRegistry $types): int
    {
        $value = (string) $this->argument('value');
        $found = str_contains($value, '/') ? array_filter([$types->find($value)]) : array_map($types->find(...), $types->typesFor($value));

        if ($found === []) {
            $this->components->error("Nothing is known about [{$value}].");

            return self::FAILURE;
        }

        $this->table(['Type', 'Group', 'Extensions'], array_map(
            static fn (array $type): array => [$type['type'], $type['group'], implode(', ', $type['extensions'])],
            array_values($found),
        ));

        return self::SUCCESS;
    }
}
