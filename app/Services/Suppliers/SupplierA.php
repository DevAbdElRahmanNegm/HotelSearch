<?php

namespace App\Services\Suppliers;

use App\DTOs\HotelSearchParams;

class SupplierA implements SupplierInterface
{
    public function getEndpoint(): string
    {
        return 'https://api.supplier-a.com/hotels/search';
    }

    public function buildQueryParams(HotelSearchParams $params): array
    {
        return [
            'destination' => $params->location,
            'checkin' => $params->checkIn,
            'checkout' => $params->checkOut,
            'occupancy' => $params->guests,
        ];
    }

    public function getName(): string
    {
        return 'Supplier A';
    }
} 