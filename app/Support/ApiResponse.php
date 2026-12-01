<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\AbstractPaginator;

/**
 * Provides a uniform JSON response envelope across all API v1 endpoints.
 */
class ApiResponse
{
    /**
     * Return a 200 OK JSON response with optional metadata.
     *
     * @param  array<string, mixed>  $meta
     */
    public static function ok(mixed $data = null, string $message = 'Success.', array $meta = [], int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => static::normalizeData($data),
            'meta' => $meta === [] ? (object) [] : $meta,
        ], $status);
    }

    /**
     * Return a 201 Created JSON response.
     *
     * @param  array<string, mixed>  $meta
     */
    public static function created(mixed $data = null, string $message = 'Created.', array $meta = []): JsonResponse
    {
        return static::ok($data, $message, $meta, 201);
    }

    /**
     * Return a paginated JSON response including standardized pagination metadata.
     */
    public static function paginated(AbstractPaginator $paginator, ?ResourceCollection $collection = null, string $message = 'Success.'): JsonResponse
    {
        $items = $collection instanceof ResourceCollection
            ? $collection->resolve(request())
            : $paginator->items();

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $items,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'last_page' => method_exists($paginator, 'lastPage') ? $paginator->lastPage() : null,
                'total' => method_exists($paginator, 'total') ? $paginator->total() : null,
            ],
        ], 200);
    }

    /**
     * Return an error JSON response with structured validation/domain error details.
     *
     * @param  array<string, mixed>  $errors
     */
    public static function error(string $message, int $status = 400, array $errors = []): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => null,
            'errors' => $errors === [] ? (object) [] : $errors,
        ], $status);
    }

    private static function normalizeData(mixed $data): mixed
    {
        if ($data instanceof JsonResource) {
            return $data->resolve(request());
        }

        return $data;
    }
}
