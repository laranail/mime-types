<?php

declare(strict_types=1);

return [
    // The JSON API. Off until you turn it on.
    'http' => [
        'enabled' => env('LARANAIL_MIME_TYPES_HTTP', false),
        'prefix'  => 'laranail/mime-types',

        // `laranail-mime-types` asks for the token below as a bearer token. Replace it with your own
        // guard (for example 'auth:sanctum') if you have one.
        'middleware' => ['api', 'throttle:120,1', 'laranail-mime-types'],

        // With the shipped middleware and no token, every request is refused.
        'token' => env('LARANAIL_MIME_TYPES_TOKEN'),
    ],
];
