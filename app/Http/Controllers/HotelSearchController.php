<?php

namespace App\Http\Controllers;

use App\Http\Requests\HotelSearchRequest;
use App\Services\HotelSearchService;
use Illuminate\Http\JsonResponse;

class HotelSearchController extends Controller
{
    public function __construct(
        private readonly HotelSearchService $hotelSearchService
    ) {}

    public function search(HotelSearchRequest $request): JsonResponse
    {
        $searchParams = $request->toSearchParams();
        $hotels = $this->hotelSearchService->searchHotels($searchParams);

        return response()->json([
            'data' => $hotels,
            'count' => count($hotels),
            'search_params' => $searchParams->toArray()
        ]);
    }
} 