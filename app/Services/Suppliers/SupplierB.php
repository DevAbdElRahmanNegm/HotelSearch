<?php

namespace App\Services\Suppliers;

use App\DTOs\HotelSearchParams;

class SupplierB implements SupplierInterface
{
    public function getEndpoint(): string
    {
        return 'https://api.supplier-b.com/v2/search';
    }

    public function buildQueryParams(HotelSearchParams $params): array
    {
        return [
            'location' => $params->location,
            'arrival_date' => $params->checkIn,
            'departure_date' => $params->checkOut,
            'guests_count' => $params->guests,
        ];
    }

    public function getName(): string
    {
        return 'Supplier B';
    }
} 