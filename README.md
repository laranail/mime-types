# laranail/mime-types

> Every known MIME type as a PHP enum, with lookups by extension and group, and an optional token-protected JSON API.

PHP `^8.4.1 || ^8.5` on Laravel `^13.0`. Not published to Packagist, so there is no registry badge.

## Install

```bash
composer require laranail/mime-types
```

It resolves through the laranail VCS repositories; see [Installation](docs/installation.md).

## Quick start guide and usage

### Getting started

Nothing to configure for lookups. The service provider registers itself.

### Usage

```php
use Simtabi\Laranail\MimeTypes\Enum\MimeType;

MimeType::IMAGE_PNG->value;                        // image/png
MimeType::IMAGE_JPEG->extensions();                // ['jpeg', 'jpg', 'jpe', 'jfif']
MimeType::tryFromExtension('docx');                // the Word case
MimeType::tryFromMime('image/jpg; charset=binary'); // MimeType::IMAGE_JPEG
```

The full walkthrough is in [Getting started](docs/getting-started.md).

## <a name="documentation"></a>Documentation

### Guides

- [Installation](docs/installation.md) — the VCS repositories.
- [Getting started](docs/getting-started.md) — the enum, groups and lookups.
- [Architecture](docs/architecture.md) — where the data comes from and how it is built.
- [Release](docs/release.md) — tagging.

### Reference

- [HTTP API](docs/tools/http-api.md) — enabling, authentication and routes.

## Contributing & security

See [CONTRIBUTING.md](CONTRIBUTING.md). Report vulnerabilities per [SECURITY.md](SECURITY.md) (security@simtabi.com).

## License

MIT © Simtabi LLC. See [LICENSE](LICENSE).
