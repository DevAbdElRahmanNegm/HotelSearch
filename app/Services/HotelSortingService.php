<?php

namespace App\Services;

use App\DTOs\Hotel;

class HotelSortingService
{
    public function sort(array $hotels, string $sortBy): array
    {
        usort($hotels, function (Hotel $a, Hotel $b) use ($sortBy) {
            return match ($sortBy) {
                'price' => $a->price <=> $b->price,
                'rating' => $b->rating <=> $a->rating,
                default => 0
            };
        });

        return $hotels;
    }
} 