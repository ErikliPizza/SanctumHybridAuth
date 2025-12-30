<?php

namespace App\Http\Controllers\Api\V1;

use App\Constants\TreatFilters;
use App\Helpers\PaginationHelper;
use App\Http\Controllers\Controller;
use App\Http\Resources\TreatResource;
use App\Models\Treat;
use Illuminate\Http\Request;

class TreatController extends Controller
{
    public function getTreats(Request $request)
    {
        return PaginationHelper::paginateCollection(
            request: $request,
            modelClass: Treat::class,
            allowedFilters: TreatFilters::getAllowedFilters(),
            allowedSorts: TreatFilters::getAllowedSorts(),
            resourceClass: TreatResource::class,
            message: 'Treats retrieved successfully'
        );
    }
}
