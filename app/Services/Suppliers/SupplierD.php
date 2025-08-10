<?php

namespace App\Services\Suppliers;

use App\DTOs\HotelSearchParams;

class SupplierD implements SupplierInterface
{
    public function getEndpoint(): string
    {
        return 'https://api.supplier-d.com/accommodations/search';
    }

    public function buildQueryParams(HotelSearchParams $params): array
    {
        return [
            'q' => $params->location,
            'check_in_date' => $params->checkIn,
            'check_out_date' => $params->checkOut,
            'pax' => $params->guests,
        ];
    }

    public function getName(): string
    {
        return 'Supplier D';
    }
} 