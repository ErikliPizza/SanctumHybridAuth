<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Database\Eloquent\Builder;

class PaginationHelper
{
    /**
     * Handle pagination logic with Spatie QueryBuilder
     *
     * @param Request $request
     * @param string|Builder $modelClass
     * @param array $allowedFilters
     * @param array $allowedSorts
     * @param string $resourceClass
     * @param string $message
     * @return JsonResponse
     */
    public static function paginateCollection(
        Request        $request,
        string|Builder $modelClass,
        array          $allowedFilters,
        array          $allowedSorts,
        string         $resourceClass,
        string         $message = 'Records retrieved successfully'
    ): JsonResponse
    {
        $perPage = $request->input('rowsPerPage', 10);

        // Create query with Spatie QueryBuilder
        $query = QueryBuilder::for($modelClass)
            ->allowedFilters($allowedFilters)
            ->allowedSorts($allowedSorts);

        // Handle pagination (0 means get all records)
        if ($perPage === 0 || $perPage === '0') {
            $items = $query->get();
            $total = $items->count();
            $data = $resourceClass::collection($items);
        } else {
            $paginator = $query->paginate($perPage);
            $total = $paginator->total();
            $data = $resourceClass::collection($paginator->items());
        }

        // Return consistent response format
        return Response::notifyOk(
            data: [
                'rows' => $data,
                'rowsNumber' => $total
            ],
            message: $message
        );
    }
}
