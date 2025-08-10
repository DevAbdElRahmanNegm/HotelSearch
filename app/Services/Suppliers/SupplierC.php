<?php

namespace App\Services\Suppliers;

use App\DTOs\HotelSearchParams;

class SupplierC implements SupplierInterface
{
    public function getEndpoint(): string
    {
        return 'https://api.supplier-c.com/hotels';
    }

    public function buildQueryParams(HotelSearchParams $params): array
    {
        return [
            'city' => $params->location,
            'start_date' => $params->checkIn,
            'end_date' => $params->checkOut,
            'num_guests' => $params->guests,
        ];
    }

    public function getName(): string
    {
        return 'Supplier C';
    }
} 