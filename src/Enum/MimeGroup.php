<?php

declare(strict_types=1);

namespace Simtabi\Laranail\MimeTypes\Enum;

use Simtabi\Laranail\Enumerator\Contracts\Enumerator;
use Simtabi\Laranail\Enumerator\Concerns\HasEnumeratorBehavior;

/** What a file is, for people: a type belongs to exactly one group. */
enum MimeGroup: string implements Enumerator
{
    use HasEnumeratorBehavior;

    case Image = 'image';
    case Video = 'video';
    case Audio = 'audio';
    case Document = 'document';
    case Spreadsheet = 'spreadsheet';
    case Presentation = 'presentation';
    case Text = 'text';
    case Archive = 'archive';
    case Font = 'font';
    case Model = 'model';
    case Application = 'application';

    /** The group of a type, whether or not the type is a MimeType case. */
    public static function of(string $type): self
    {
        $type = strtolower($type);
        [$top, $sub] = array_pad(explode('/', $type, 2), 2, '');

        return match (true) {
            $top === 'image'                                                                    => self::Image,
            $top === 'video'                                                                    => self::Video,
            $top === 'audio'                                                                    => self::Audio,
            $top === 'font' || str_starts_with($sub, 'font') || str_starts_with($sub, 'x-font') => self::Font,
            $top === 'model'                                                                    => self::Model,
            $type === 'text/csv' || $type === 'text/tab-separated-values'
                || preg_match('/spreadsheet|ms-excel/', $sub) === 1                                                                                              => self::Spreadsheet,
            preg_match('/presentation|ms-powerpoint|keynote/', $sub) === 1                                                                                       => self::Presentation,
            preg_match('/^(pdf|rtf|msword|epub\+zip)$|wordprocessing|opendocument\.text|ms-word|iwork\.pages/', $sub) === 1                                      => self::Document,
            preg_match('/^(zip|gzip|x-tar|x-bzip2?|x-7z-compressed|vnd\.rar|x-rar-compressed|x-xz|zstd|x-lzma|x-compressed-tar|x-zip-compressed)$/', $sub) === 1 => self::Archive,
            $top === 'text'                                                                                                                                      => self::Text,
            default                                                                                                                                              => self::Application,
        };
    }
}
