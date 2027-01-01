# Architecture

One generated data file, one generated enum, and a registry that reads the file.

## Where the data comes from

| Source | Licence | Gives |
|---|---|---|
| Apache httpd `mime.types` | Public domain | Types and extensions |
| `symfony/mime` | MIT | Types and extensions |
| `league/mime-type-detection` | MIT | Extensions |
| `guzzlehttp/psr7` | MIT | Extensions |
| [mime-db](https://github.com/jshttp/mime-db) 1.54.0 | MIT | Types and extensions |
| [IANA media types registry](https://www.iana.org/assignments/media-types/media-types.xhtml) | Published by IANA | Registered types |

mime-db's `db.json` and the IANA CSVs are passed to `tools/build-data.php` with `--mime-db` and `--iana`; they are not kept in the repository. The sources are needed only to build: applications install none of them for this. mime-db is copyright its contributors and used under the MIT licence.

Each entry records which sources named it. Rebuilding only adds, so a released case never disappears.

## Which type an extension means

A short list in `MimeTypeRegistry` settles the common ones. Otherwise a name without `x-` wins, then the type more sources agree on.

## Why an enum and a data file

The enum gives names that tools can complete and check. The data file holds what varies per type, so the enum stays a list of cases.

---

[← Docs index](../README.md#documentation)
