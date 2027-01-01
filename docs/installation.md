# Installation

Add the VCS repositories, then require the package.

## Repositories

Composer reads repositories only from your own `composer.json`.

```json
{
    "repositories": [
        { "type": "vcs", "url": "https://github.com/laranail/mime-types" },
        { "type": "vcs", "url": "https://github.com/laranail/package-tools" },
        { "type": "vcs", "url": "https://github.com/laranail/console" },
        { "type": "vcs", "url": "https://github.com/laranail/enumerator" }
    ]
}
```

## Require

```bash
composer require laranail/mime-types:^0.1
```

---

[← Docs index](../README.md#documentation)
