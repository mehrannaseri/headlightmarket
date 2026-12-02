<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\ProductResource;
use App\Models\MetaTag;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    private const PER_PAGE = 100;
    private const VALID_SORTS = ['date_added_desc', 'date_updated_desc', 'product_id_desc'];

    public function index(Request $request)
    {
        $body = $request->json()->all();

        if (empty($body)) {
            return response()->json(['error' => 'Request body is empty'], 400);
        }

        if (array_key_exists('page_urls', $body)) {
            return $this->handlePageUrls($body['page_urls']);
        }

        if (array_key_exists('page_uniques', $body)) {
            return $this->handlePageUniques($body['page_uniques']);
        }

        if (isset($body['sort']) && $body['sort'] === 'product_id_desc') {
            return $this->handleCursorPagination($body);
        }

        if (isset($body['page']) && !isset($body['sort'])) {
            return response()->json(['error' => 'sort parameter is not provided'], 400);
        }

        if (isset($body['sort']) && !isset($body['page'])) {
            return response()->json(['error' => 'page parameter is not provided'], 400);
        }

        if (isset($body['page']) && isset($body['sort'])) {
            if (!in_array($body['sort'], self::VALID_SORTS)) {
                return response()->json(['error' => 'Invalid sort value. Allowed: ' . implode(', ', self::VALID_SORTS)], 400);
            }
            return $this->handlePagination((int) $body['page'], $body['sort']);
        }

        return response()->json(['error' => 'Invalid request parameters'], 400);
    }

    private function handlePageUrls(array $urls)
    {
        $ids = [];
        foreach ($urls as $url) {
            $slug = basename(rtrim($url, '/'));
            $metaTag = MetaTag::where('flag', $slug)->first();
            if ($metaTag) {
                $ids[] = $metaTag->model_id;
            } else {
                $title = str_replace('-', ' ', $slug);
                $product = Product::where('name', $title)->first();
                if ($product) {
                    $ids[] = $product->id;
                }
            }
        }

        if (empty($ids)) {
            return $this->emptyResponse();
        }

        $products = Product::with('file.data', 'files.data', 'values.attribute', 'categories')
            ->whereIn('id', $ids)
            ->get();

        $this->attachSpecs($products);

        return $this->buildResponse($products, 1, $products->count(), 1);
    }

    private function handlePageUniques(array $uniques)
    {
        $products = Product::with('file.data', 'files.data', 'values.attribute', 'categories')
            ->whereIn('id', $uniques)
            ->get();

        $this->attachSpecs($products);

        $total = $products->count();
        return $this->buildResponse($products, 1, $total, 1);
    }

    private function handlePagination(int $page, string $sort)
    {
        $query = Product::with('file.data', 'files.data', 'values.attribute', 'categories');

        match ($sort) {
            'date_updated_desc' => $query->orderByDesc('updated_at'),
            default             => $query->orderByDesc('created_at'),
        };

        $paginated = $query->paginate(self::PER_PAGE, ['*'], 'page', $page);
        $this->attachSpecs($paginated);

        return $this->buildResponse($paginated, $page, $paginated->total(), $paginated->lastPage());
    }

    private function handleCursorPagination(array $body)
    {
        $query = Product::with('file.data', 'files.data', 'values.attribute', 'categories')
            ->orderByDesc('id');

        if (isset($body['cursor'])) {
            $query->where('id', '<', (int) $body['cursor']);
        }

        $products = $query->limit(self::PER_PAGE)->get();
        $this->attachSpecs($products);

        $nextCursor = $products->count() === self::PER_PAGE
            ? (string) $products->last()->id
            : null;

        return response()->json([
            'api_version'  => 'torob_api_v3',
            'current_page' => 1,
            'total'        => null,
            'max_pages'    => null,
            'next_cursor'  => $nextCursor,
            'products'     => ProductResource::collection($products),
        ]);
    }

    private function attachSpecs($products): void
    {
        foreach ($products as $product) {
            $specifics = [];
            foreach ($product->values as $value) {
                $specifics[$value->attribute->name] = $value->value;
            }
            $product->specifics = $specifics;
        }
    }

    private function buildResponse($products, int $currentPage, int $total, int $maxPages)
    {
        return response()->json([
            'api_version'  => 'torob_api_v3',
            'current_page' => $currentPage,
            'total'        => $total,
            'max_pages'    => $maxPages,
            'next_cursor'  => null,
            'products'     => ProductResource::collection($products),
        ]);
    }

    private function emptyResponse()
    {
        return response()->json([
            'api_version'  => 'torob_api_v3',
            'current_page' => 1,
            'total'        => 0,
            'max_pages'    => 1,
            'next_cursor'  => null,
            'products'     => [],
        ]);
    }
}
