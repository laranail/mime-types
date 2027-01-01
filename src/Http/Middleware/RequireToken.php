<?php

declare(strict_types=1);

namespace Simtabi\Laranail\MimeTypes\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\Config\Repository;
use Symfony\Component\HttpFoundation\Response;

/** Bearer token check. It refuses everything while no token is configured. */
final class RequireToken
{
    public function __construct(private readonly Repository $config) {}

    public function handle(Request $request, Closure $next): Response
    {
        $token = (string) $this->config->get('laranail.mime-types.http.token');

        if ($token === '' || ! hash_equals($token, (string) $request->bearerToken())) {
            return new JsonResponse(['message' => 'Unauthenticated.'], 401, ['WWW-Authenticate' => 'Bearer']);
        }

        return $next($request);
    }
}
