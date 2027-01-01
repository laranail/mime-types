<?php

declare(strict_types=1);

namespace Simtabi\Laranail\MimeTypes\Tests\Feature;

use Simtabi\Laranail\MimeTypes\Enum\MimeType;
use PHPUnit\Framework\Attributes\DataProvider;
use Simtabi\Laranail\MimeTypes\Enum\MimeGroup;
use Simtabi\Laranail\MimeTypes\Tests\TestCase;
use Simtabi\Laranail\MimeTypes\MimeTypeRegistry;

final class DataSetTest extends TestCase
{
    /** @return iterable<string, array{string, string}> */
    public static function common(): iterable
    {
        foreach ([
            'pdf'  => 'application/pdf', 'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'gif' => 'image/gif',
            'webp' => 'image/webp', 'svg' => 'image/svg+xml', 'mp3' => 'audio/mpeg', 'mp4' => 'video/mp4', 'm4a' => 'audio/mp4',
            'txt'  => 'text/plain', 'csv' => 'text/csv', 'html' => 'text/html', 'js' => 'text/javascript', 'json' => 'application/json',
            'xml'  => 'application/xml', 'zip' => 'application/zip', 'gz' => 'application/gzip',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ] as $extension => $type) {
            yield $extension => [(string) $extension, $type];
        }
    }

    public function test_the_enum_and_the_data_file_hold_the_same_types(): void
    {
        $types = array_keys(MimeTypeRegistry::shared()->all());

        $this->assertGreaterThan(1500, count($types));
        $this->assertSame($types, array_column(MimeType::cases(), 'value'));
    }

    #[DataProvider('common')]
    public function test_common_extensions_give_the_expected_type(string $extension, string $type): void
    {
        $this->assertSame($type, MimeType::tryFromExtension(strtoupper(".{$extension}"))?->value);
        $this->assertContains($extension, MimeType::from($type)->extensions());
    }

    public function test_names_clients_send_resolve_to_the_standard_case(): void
    {
        $this->assertSame(MimeType::IMAGE_JPEG, MimeType::tryFromMime('IMAGE/JPG; charset=binary'));
        $this->assertSame(MimeType::APPLICATION_ZIP, MimeType::tryFromMime('application/x-zip-compressed'));
        $this->assertNull(MimeType::tryFromMime('nothing/here'));
        $this->assertNull(MimeType::tryFromExtension('no-such-extension'));
    }

    public function test_every_type_has_one_group(): void
    {
        foreach ([
            'image/png'                     => 'image', 'application/pdf' => 'document', 'text/csv' => 'spreadsheet', 'application/zip' => 'archive',
            'application/vnd.ms-powerpoint' => 'presentation', 'font/woff2' => 'font', 'text/plain' => 'text',
            'application/json'              => 'application', 'model/stl' => 'model',
        ] as $type => $group) {
            $this->assertSame($group, MimeGroup::of($type)->value, $type);
        }

        $this->assertContains('image/png', MimeTypeRegistry::shared()->search('png', MimeGroup::Image));
        $this->assertSame([], MimeTypeRegistry::shared()->search('png', MimeGroup::Audio));
    }

    public function test_browser_executable_types_are_marked(): void
    {
        $this->assertTrue(MimeType::IMAGE_SVG_PLUS_XML->isExecutableByBrowsers());
        $this->assertTrue(MimeType::TEXT_HTML->isExecutableByBrowsers());
        $this->assertFalse(MimeType::IMAGE_PNG->isExecutableByBrowsers());
    }

    public function test_the_enum_was_generated_from_the_data_file(): void
    {
        exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(dirname(__DIR__, 2) . '/tools/build-data.php') . ' --no-sources --check', $output, $status);

        $this->assertSame(0, $status, 'Run composer build-data and commit the result.');
    }
}
