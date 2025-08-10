<?php

namespace App\Services;

use App\DTOs\Hotel;
use App\DTOs\HotelSearchParams;

class HotelFilterService
{
    public function filter(array $hotels, HotelSearchParams $params): array
    {
        return array_filter($hotels, function (Hotel $hotel) use ($params) {
            return $hotel->matchesCriteria($params);
        });
    }
} 