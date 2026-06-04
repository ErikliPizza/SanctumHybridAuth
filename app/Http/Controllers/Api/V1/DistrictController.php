<?php

namespace App\Http\Controllers\Api\V1;

use App\Constants\DistrictFilters;
use App\Http\Controllers\Controller;
use App\Http\Resources\DistrictResource;
use App\Models\District;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Spatie\QueryBuilder\QueryBuilder;

class DistrictController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return Response::notifyOk(
            DistrictResource::collection(QueryBuilder::for(District::class)
                ->allowedFilters(DistrictFilters::getAllowedFilters())
                ->allowedSorts(DistrictFilters::getAllowedSorts())
                ->allowedIncludes(['city'])
                ->defaultSort('name')
                ->jsonPaginate()
            )
        );
    }

    public function show(District $district): JsonResponse
    {
        return Response::notifyOk(
            data: DistrictResource::make($district->loadMissing('city')),
            message: 'District retrieved successfully'
        );
    }
}
