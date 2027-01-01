<?php

declare(strict_types=1);

namespace Simtabi\Laranail\MimeTypes;

use Simtabi\Laranail\MimeTypes\Enum\MimeGroup;

/** Lookups over the data set. It reads one generated file and needs no framework. */
final class MimeTypeRegistry
{
    /** Names still sent by browsers and libmagic => the standard name. */
    public const array ALIASES = [
        'application/csv'              => 'text/csv',
        'application/x-zip-compressed' => 'application/zip',
        'audio/mp3'                    => 'audio/mpeg',
        'audio/x-m4a'                  => 'audio/mp4',
        'image/jpg'                    => 'image/jpeg',
        'image/pjpeg'                  => 'image/jpeg',
    ];

    /**
     * Extensions several types claim, or that a source maps oddly => the type people mean.
     */
    private const array PREFERRED = [
        'aac'  => 'audio/aac',
        'csv'  => 'text/csv',
        'fdf'  => 'application/vnd.fdf',
        'hdp'  => 'image/vnd.ms-photo',
        'jpeg' => 'image/jpeg',
        'jpg'  => 'image/jpeg',
        'jpgm' => 'video/jpm',
        'jpm'  => 'video/jpm',
        'js'   => 'text/javascript',
        'json' => 'application/json',
        'jxr'  => 'image/vnd.ms-photo',
        'm4a'  => 'audio/mp4',
        'mjs'  => 'text/javascript',
        'mp3'  => 'audio/mpeg',
        'mp4'  => 'video/mp4',
        'ogg'  => 'audio/ogg',
        'pic'  => 'image/pict',
        'ra'   => 'audio/vnd.m-realaudio',
        'rar'  => 'application/vnd.rar',
        'rax'  => 'audio/vnd.m-realaudio',
        'spl'  => 'application/futuresplash',
        'swf'  => 'application/futuresplash',
        'tnef' => 'application/ms-tnef',
        'tnf'  => 'application/ms-tnef',
        'wav'  => 'audio/wav',
        'xml'  => 'application/xml',
        'yt'   => 'application/vnd.youtube.yt',
        'zip'  => 'application/zip',
    ];

    private const array BROWSER_EXECUTABLE = [
        'application/ecmascript', 'application/javascript', 'application/x-javascript', 'application/xhtml+xml',
        'application/xml', 'image/svg+xml', 'text/ecmascript', 'text/html', 'text/javascript', 'text/xml',
    ];

    private static ?self $shared = null;

    /** @var array<string, array{extensions: list<string>, sources: list<string>}>|null */
    private ?array $types = null;

    /** @var array<string, list<string>>|null extension => types */
    private ?array $extensions = null;

    /** The data never changes in a process, so one copy serves the enum and the container. */
    public static function shared(): self
    {
        return self::$shared ??= new self;
    }

    /** @return array<string, array{extensions: list<string>, sources: list<string>}> */
    public function all(): array
    {
        return $this->types ??= require dirname(__DIR__) . '/resources/data/mime-types.php';
    }

    /** Lower case, without parameters, under its standard name. */
    public function canonical(string $mime): string
    {
        $mime = strtolower(trim(explode(';', $mime, 2)[0]));

        return self::ALIASES[$mime] ?? $mime;
    }

    public function has(string $mime): bool
    {
        return isset($this->all()[$this->canonical($mime)]);
    }

    /** @return array{type: string, group: string, extensions: list<string>, sources: list<string>}|null */
    public function find(string $mime): ?array
    {
        $type = $this->canonical($mime);
        $entry = $this->all()[$type] ?? null;

        return $entry === null ? null : ['type' => $type, 'group' => MimeGroup::of($type)->value] + $entry;
    }

    /** @return list<string> */
    public function extensionsFor(string $mime): array
    {
        return $this->all()[$this->canonical($mime)]['extensions'] ?? [];
    }

    /** @return list<string> every type using the extension, the preferred one first */
    public function typesFor(string $extension): array
    {
        $extension = strtolower(ltrim(trim($extension), '.'));

        if ($this->extensions === null) {
            $this->extensions = [];
            $ranked = [];

            foreach ($this->all() as $type => $entry) {
                foreach ($entry['extensions'] as $position => $known) {
                    // Registered-looking names first, then the type more sources agree on.
                    $ranked[$known][$type] = [str_contains($type, '/x-') ? 1 : 0, -count($entry['sources']), $position === 0 ? 0 : 1, $type];
                }
            }

            foreach ($ranked as $known => $types) {
                asort($types);
                $this->extensions[$known] = array_keys($types);
            }
        }

        $types = $this->extensions[$extension] ?? [];
        $preferred = self::PREFERRED[$extension] ?? null;

        return $preferred !== null && in_array($preferred, $types, true)
            ? [$preferred, ...array_values(array_diff($types, [$preferred]))]
            : $types;
    }

    public function typeFor(string $extension): ?string
    {
        return $this->typesFor($extension)[0] ?? null;
    }

    public function isExecutableByBrowsers(string $mime): bool
    {
        return in_array($this->canonical($mime), self::BROWSER_EXECUTABLE, true);
    }

    /** @return list<string> types whose name or extension contains the text, in the group when given */
    public function search(string $text = '', ?MimeGroup $group = null): array
    {
        $text = strtolower(trim($text));
        $found = [];

        foreach ($this->all() as $type => $entry) {
            if (($group === null || MimeGroup::of($type) === $group)
                && ($text === '' || str_contains($type, $text) || in_array(ltrim($text, '.'), $entry['extensions'], true))) {
                $found[] = $type;
            }
        }

        return $found;
    }
}
