<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\EmallsProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class EmallsController extends Controller
{
    /** Default / max products per page (Emalls: item_per_page) */
    private const DEFAULT_PER_PAGE = 50;
    private const MAX_PER_PAGE = 200;

    /**
     * Emalls product feed.
     * Method: GET / POST
     * URL: /list?page=1&item_per_page=50
     */
    public function index(Request $request)
    {
        $page = (int) ($request->query('page') ?? $request->input('page', 1));
        $page = max($page, 1);

        $itemPerPage = (int) ($request->query('item_per_page') ?? $request->input('item_per_page', self::DEFAULT_PER_PAGE));
        $itemPerPage = min(max($itemPerPage, 1), self::MAX_PER_PAGE);

        $paginated = Product::with('file.data', 'files.data', 'values.attribute', 'categories')
            ->orderByDesc('id')
            ->paginate($itemPerPage, ['*'], 'page', $page);

        $this->attachSpecs($paginated);

        return response()->json([
            'success'       => true,
            'products'      => EmallsProductResource::collection($paginated),
            'total_items'   => $paginated->total(),
            'pages_count'   => $paginated->lastPage(),
            'item_per_page' => $itemPerPage,
            'page_num'      => $paginated->currentPage(),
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
}