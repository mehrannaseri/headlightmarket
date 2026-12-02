<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
    public function success($data = []): JsonResponse
    {
        $paginate = $this->paginate($data);
        return response()->json(['result' => $data, 'paginate' => $paginate]);
    }

    public function error($code, $error = '') :JsonResponse
    {
        return response()->json(['message' => $error], $code);
    }

    /**
     * @param $data
     * @return array|null
     */
    private function paginate($data) :array|null
    {
        if(isset($data->resource) and $data->resource instanceof LengthAwarePaginator){
            return [
                'totalItems' => $data->total(),
                'perPage' => $data->perPage(),
                'nextPage' => $data->lastPage() == $data->currentPage() ? $data->currentPage() : $data->currentPage() + 1,
                'lastPage' => $data->lastPage()
            ];
        }
        return null;
    }

}
