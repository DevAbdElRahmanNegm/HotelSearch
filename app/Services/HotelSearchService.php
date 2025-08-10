<?php

namespace App\Services;

use App\DTOs\Hotel;
use App\DTOs\HotelSearchParams;
use App\Services\Suppliers\SupplierInterface;
use App\Services\HotelNormalizationService;
use App\Services\HotelDeduplicationService;
use App\Services\HotelFilterService;
use App\Services\HotelSortingService;
use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HotelSearchService
{
    public function __construct(
        private readonly HotelNormalizationService $normalizationService,
        private readonly HotelDeduplicationService $deduplicationService,
        private readonly HotelFilterService $filterService,
        private readonly HotelSortingService $sortingService,
        private readonly array $suppliers = []
    ) {}

    public function searchHotels(HotelSearchParams $params): array
    {
        $supplierResponses = $this->querySuppliers($params);
        $normalizedHotels = $this->normalizationService->normalizeSupplierResponses($supplierResponses);
        $deduplicatedHotels = $this->deduplicationService->deduplicate($normalizedHotels);
        $filteredHotels = $this->filterService->filter($deduplicatedHotels, $params);
        $sortedHotels = $this->sortingService->sort($filteredHotels, $params->sortBy);
        
        return array_map(fn(Hotel $hotel) => $hotel->toArray(), $sortedHotels);
    }

    private function querySuppliers(HotelSearchParams $params): array
    {
        $responses = Http::pool(function (Pool $pool) use ($params) {
            $requests = [];
            $suppliers = $this->getSuppliers();
            
            foreach ($suppliers as $supplierName => $supplier) {
                $requests[$supplierName] = $pool
                    ->timeout(10)
                    ->retry(2, 100)
                    ->get($supplier->getEndpoint(), $supplier->buildQueryParams($params));
            }
            
            return $requests;
        });

        $results = [];
        foreach ($responses as $supplierName => $response) {
            try {
                if ($response->successful()) {
                    $results[$supplierName] = [
                        'success' => true,
                        'data' => $response->json(),
                        'supplier' => $supplierName
                    ];
                } else {
                    Log::warning("Supplier {$supplierName} returned error", [
                        'status' => $response->status(),
                        'body' => $response->body()
                    ]);
                    $results[$supplierName] = [
                        'success' => false,
                        'error' => "HTTP {$response->status()}",
                        'supplier' => $supplierName
                    ];
                }
            } catch (\Exception $e) {
                Log::error("Supplier {$supplierName} request failed", [
                    'exception' => $e->getMessage(),
                    'params' => $params->toArray()
                ]);
                $results[$supplierName] = [
                    'success' => false,
                    'error' => $e->getMessage(),
                    'supplier' => $supplierName
                ];
            }
        }

        return $results;
    }

    private function getSuppliers(): array
    {
        if (empty($this->suppliers)) {
            return [
                'SupplierA' => app(\App\Services\Suppliers\SupplierA::class),
                'SupplierB' => app(\App\Services\Suppliers\SupplierB::class),
                'SupplierC' => app(\App\Services\Suppliers\SupplierC::class),
                'SupplierD' => app(\App\Services\Suppliers\SupplierD::class),
            ];
        }
        
        return $this->suppliers;
    }
} 