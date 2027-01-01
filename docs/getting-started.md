# Getting started

Use the enum where you would type a MIME string.

## In place of strings

```php
use Simtabi\Laranail\MimeTypes\Enum\MimeType;

private const array IMAGES = [MimeType::IMAGE_JPEG->value, MimeType::IMAGE_PNG->value];

$request->validate(['file' => ['mimetypes:' . implode(',', self::IMAGES)]]);
```

A case name is the type in capitals, with `+` written as `_PLUS_`: `image/svg+xml` is `IMAGE_SVG_PLUS_XML`.

## What a case knows

```php
MimeType::APPLICATION_PDF->extension();            // pdf
MimeType::APPLICATION_PDF->mimeGroup();            // MimeGroup::Document
MimeType::IMAGE_SVG_PLUS_XML->isExecutableByBrowsers(); // true
MimeType::IMAGE_PNG->is('image/png');              // from laranail/enumerator
```

## Lookups

```php
use Simtabi\Laranail\MimeTypes\Enum\MimeGroup;
use Simtabi\Laranail\MimeTypes\MimeTypeRegistry;

$types = app(MimeTypeRegistry::class);

$types->typeFor('.JPG');                  // image/jpeg
$types->typesFor('xml');                  // every type using it, the preferred one first
$types->find('image/jpg');                // type, group, extensions, sources
$types->search('sheet', MimeGroup::Spreadsheet);
```

```bash
php artisan laranail::mime-types.lookup docx
```

## What this does not do

It does not read files. To find the type of an upload, read its bytes (`finfo`) and look the answer up here. An extension or a client's `Content-Type` proves nothing about a file.

---

[← Docs index](../README.md#documentation)
