<?php

declare(strict_types=1);

namespace Simtabi\Laranail\MimeTypes\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Simtabi\Laranail\MimeTypes\Enum\MimeGroup;
use Simtabi\Laranail\MimeTypes\MimeTypeRegistry;
use Illuminate\Contracts\Validation\Factory as Validator;

/** Read-only lookups. Nothing here writes, uploads or touches a file system. */
final class MimeTypeController
{
    public function __construct(
        private readonly MimeTypeRegistry $types,
        private readonly Validator $validator,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $query = $this->validator->make($request->query(), [
            'q'        => ['sometimes', 'string', 'max:100'],
            'group'    => ['sometimes', 'string', 'in:' . implode(',', array_column(MimeGroup::cases(), 'value'))],
            'page'     => ['sometimes', 'integer', 'min:1', 'max:100000'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:200'],
        ])->validate();

        $found = $this->types->search($query['q'] ?? '', isset($query['group']) ? MimeGroup::from($query['group']) : null);
        $perPage = (int) ($query['per_page'] ?? 50);
        $page = (int) ($query['page'] ?? 1);

        return $this->json([
            'data' => array_map($this->types->find(...), array_slice($found, ($page - 1) * $perPage, $perPage)),
            'meta' => ['total' => count($found), 'page' => $page, 'per_page' => $perPage],
        ]);
    }

    public function show(string $type, string $subtype): JsonResponse
    {
        $found = $this->types->find("{$type}/{$subtype}");

        return $found === null ? $this->missing('Unknown media type.') : $this->json(['data' => $found]);
    }

    public function extension(string $extension): JsonResponse
    {
        $types = $this->types->typesFor($extension);

        return $types === []
            ? $this->missing('Unknown extension.')
            : $this->json(['data' => array_map($this->types->find(...), $types)]);
    }

    public function groups(): JsonResponse
    {
        return $this->json(['data' => array_column(MimeGroup::cases(), 'value')]);
    }

    /** @param array<string, mixed> $body */
    private function json(array $body): JsonResponse
    {
        return new JsonResponse($body, 200, ['Cache-Control' => 'private, max-age=3600', 'X-Content-Type-Options' => 'nosniff']);
    }

    private function missing(string $message): JsonResponse
    {
        return new JsonResponse(['message' => $message], 404);
    }
}
