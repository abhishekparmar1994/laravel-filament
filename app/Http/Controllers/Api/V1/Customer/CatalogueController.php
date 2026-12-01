<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Customer;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Customer\CategoryResource;
use App\Http\Resources\Api\V1\Customer\ProductResource;
use App\Models\Category;
use App\Models\Product;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    public function categories(Request $request): JsonResponse
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return ApiResponse::ok(CategoryResource::collection($categories)->resolve($request));
    }

    public function products(Request $request): JsonResponse
    {
        $categoryId = $request->query('category_id');
        $search = $request->query('search');
        $featured = $request->query('featured');

        $products = Product::query()
            ->with(['category', 'weightOptions'])
            ->where('is_active', true)
            ->where(function ($query): void {
                $query->where('current_stock', '>', 0)
                    ->orWhere('allow_out_of_stock_order', true);
            })
            ->when(is_numeric($categoryId), fn ($q) => $q->where('category_id', (int) $categoryId))
            ->when($featured === '1' || $featured === 'true', fn ($q) => $q->where('is_featured', true))
            ->when(is_string($search) && trim($search) !== '', function ($q) use ($search): void {
                $term = '%'.trim($search).'%';
                $q->where(fn ($sub) => $sub->where('name_en', 'like', $term)->orWhere('name_local', 'like', $term));
            })
            ->orderByDesc('is_featured')
            ->orderBy('name_en')
            ->paginate(30);

        return ApiResponse::paginated($products, ProductResource::collection($products));
    }

    public function showProduct(Product $product): JsonResponse
    {
        if (! $product->is_active) {
            return ApiResponse::error('Product not found.', 404);
        }

        $product->load(['category', 'weightOptions']);

        return ApiResponse::ok(new ProductResource($product));
    }
}
