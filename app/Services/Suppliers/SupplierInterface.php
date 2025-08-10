<?php

namespace App\Services\Suppliers;

use App\DTOs\HotelSearchParams;

interface SupplierInterface
{
    public function getEndpoint(): string;

    public function buildQueryParams(HotelSearchParams $params): array;

    public function getName(): string;
} 