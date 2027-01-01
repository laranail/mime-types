# HTTP API

Four read-only JSON routes for clients that are not PHP. Off until you turn it on.

## Enable

```dotenv
LARANAIL_MIME_TYPES_HTTP=true
LARANAIL_MIME_TYPES_TOKEN=
```

Set the token to a long random value, for example from `php -r "echo bin2hex(random_bytes(32));"`. Without one every request is refused.

Send it as `Authorization: Bearer …`, over HTTPS only. To use your own guard, replace `laranail-mime-types` in `http.middleware` (`php artisan vendor:publish --tag=laranail::mime-types-config`). Keep a throttle in the list.

## Routes

Under `laranail/mime-types`, named `laranail-mime-types.*`.

| Request | Returns |
|---|---|
| `GET types?q=&group=&page=&per_page=` | `{data: [...], meta: {total, page, per_page}}`, 50 a page, 200 at most |
| `GET types/{type}/{subtype}` | one entry: `type`, `group`, `extensions`, `sources` |
| `GET extensions/{extension}` | every type using it, the preferred one first |
| `GET groups` | the group names |

```bash
curl -H "Authorization: Bearer $TOKEN" https://example.test/laranail/mime-types/extensions/pdf
```

Answers are 200, 401, 404, 422 for a bad parameter, and 429 over the rate limit. The API accepts no uploads and writes nothing.

---

[← Docs index](../../README.md#documentation)
