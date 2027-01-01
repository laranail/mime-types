<?php

declare(strict_types=1);

namespace Simtabi\Laranail\MimeTypes\Concerns;

use Simtabi\Laranail\MimeTypes\Enum\MimeGroup;
use Simtabi\Laranail\MimeTypes\MimeTypeRegistry;

/** What a MimeType case knows about itself. */
trait DescribesMimeType
{
    /** The case for a type as a client might write it: any case, with parameters, or an old name. */
    public static function tryFromMime(string $mime): ?self
    {
        return self::tryFrom(MimeTypeRegistry::shared()->canonical($mime));
    }

    public static function tryFromExtension(string $extension): ?self
    {
        $type = MimeTypeRegistry::shared()->typeFor($extension);

        return $type === null ? null : self::from($type);
    }

    /** `image` for image/png. */
    public function topLevel(): string
    {
        return strstr($this->value, '/', true) ?: $this->value;
    }

    public function mimeGroup(): MimeGroup
    {
        return MimeGroup::of($this->value);
    }

    /** @return list<string> the preferred one first; empty when none is known */
    public function extensions(): array
    {
        return MimeTypeRegistry::shared()->extensionsFor($this->value);
    }

    public function extension(): ?string
    {
        return $this->extensions()[0] ?? null;
    }

    /** Whether a browser may run it as a page or a script. Never show an uploaded one inline. */
    public function isExecutableByBrowsers(): bool
    {
        return MimeTypeRegistry::shared()->isExecutableByBrowsers($this->value);
    }
}
