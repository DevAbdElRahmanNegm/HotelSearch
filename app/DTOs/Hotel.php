<?php

namespace App\DTOs;

class Hotel
{
    public function __construct(
        public readonly string $name,
        public readonly string $location,
        public readonly float $price,
        public readonly float $rating,
        public readonly float $lat,
        public readonly float $lng,
        public readonly string $availableFrom,
        public readonly string $availableTo,
        public readonly string $supplier
    ) {}

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'location' => $this->location,
            'price' => $this->price,
            'rating' => $this->rating,
            'lat' => $this->lat,
            'lng' => $this->lng,
            'available_from' => $this->availableFrom,
            'available_to' => $this->availableTo,
            'supplier' => $this->supplier
        ];
    }

    public function getDeduplicationKey(): string
    {
        return md5(strtolower(trim($this->name)) . '|' . strtolower(trim($this->location)));
    }

    public function getLocationKey(): string
    {
        $roundedLat = round($this->lat, 3);
        $roundedLng = round($this->lng, 3);
        return "{$roundedLat},{$roundedLng}";
    }

    public function matchesCriteria(HotelSearchParams $params): bool
    {
        if ($params->minPrice !== null && $this->price < $params->minPrice) {
            return false;
        }

        if ($params->maxPrice !== null && $this->price > $params->maxPrice) {
            return false;
        }

        return true;
    }
} 