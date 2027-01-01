# Changelog

All notable changes to `laranail/mime-types` are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/)
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.1.2] - 2027-01-01

### Changed

- PHP 8.5 or newer is required. Applications on PHP 8.4 keep resolving 0.1.1.

## [0.1.1] - 2027-01-01

### Added

- 1662 more types, from mime-db 1.54.0 and the IANA media types registry: 3542 in all. No released
  case is renamed, and every extension means what it did in 0.1.0.

## [0.1.0] - 2027-01-01

### Added

- `MimeType`, an enum of 1880 media types, and `MimeGroup`.
- `MimeTypeRegistry`: lookups by type, extension, group and text.
- A read-only JSON API, off by default and protected by a bearer token.
- `laranail::mime-types.lookup`.
