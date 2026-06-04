<?php

namespace App\Http\Controllers\Api\V1;

use App\Constants\CityFilters;
use App\Http\Controllers\Controller;
use App\Http\Resources\CityResource;
use App\Models\City;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Spatie\QueryBuilder\QueryBuilder;

class CityController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return Response::notifyOk(
            CityResource::collection(QueryBuilder::for(City::class)
                ->allowedFilters(CityFilters::getAllowedFilters())
                ->allowedSorts(CityFilters::getAllowedSorts())
                ->allowedIncludes(['districts'])
                ->defaultSort('name')
                ->jsonPaginate()
            )
        );
    }

    public function show(City $city): JsonResponse
    {
        return Response::notifyOk(
            data: CityResource::make($city->loadMissing('districts')),
            message: 'City retrieved successfully'
        );
    }
}
