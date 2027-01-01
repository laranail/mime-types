# Changelog

All notable changes to `laranail/mime-types` are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/)
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.1.0] - 2027-01-01

### Added

- `MimeType`, an enum of 1880 media types, and `MimeGroup`.
- `MimeTypeRegistry`: lookups by type, extension, group and text.
- A read-only JSON API, off by default and protected by a bearer token.
- `laranail::mime-types.lookup`.
