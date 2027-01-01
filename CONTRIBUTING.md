# Contributing to `laranail/mime-types`

Where this file is silent, the [laranail contributing guide](https://github.com/laranail/.github/blob/HEAD/CONTRIBUTING.md) applies.

## Getting set up

```bash
composer install
vendor/bin/phpunit
```

## The data set

`resources/data/mime-types.php` and `src/Enum/MimeType.php` are generated. Change the sources or
`tools/build-data.php`, run `composer build-data`, and commit the result. Rebuilding only adds types,
so a released enum case never disappears.

## Pull requests

Branch from `main`, keep the subject line under 72 characters and in the imperative, and add a
`CHANGELOG.md` entry under `## [Unreleased]`.
