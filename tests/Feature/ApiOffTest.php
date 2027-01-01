<?php

declare(strict_types=1);

namespace Simtabi\Laranail\MimeTypes\Tests\Feature;

use Simtabi\Laranail\MimeTypes\Tests\TestCase;

final class ApiOffTest extends TestCase
{
    public function test_the_api_is_off_by_default(): void
    {
        $this->getJson('laranail/mime-types/groups')->assertNotFound();
    }
}
