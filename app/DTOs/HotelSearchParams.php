<?php

namespace App\DTOs;

class HotelSearchParams
{
    public function __construct(
        public readonly string $location,
        public readonly string $checkIn,
        public readonly string $checkOut,
        public readonly int $guests = 2,
        public readonly ?float $minPrice = null,
        public readonly ?float $maxPrice = null,
        public readonly string $sortBy = 'price'
    ) {}

    public function toArray(): array
    {
        return [
            'location' => $this->location,
            'check_in' => $this->checkIn,
            'check_out' => $this->checkOut,
            'guests' => $this->guests,
            'min_price' => $this->minPrice,
            'max_price' => $this->maxPrice,
            'sort_by' => $this->sortBy
        ];
    }
} 