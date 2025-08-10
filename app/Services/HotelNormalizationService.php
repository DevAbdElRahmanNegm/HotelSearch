<?php

namespace App\Services;

use App\DTOs\Hotel;
use Illuminate\Support\Facades\Log;

class HotelNormalizationService
{
    public function normalizeSupplierResponses(array $supplierResponses): array
    {
        $normalizedHotels = [];

        foreach ($supplierResponses as $supplierName => $response) {
            if (!$response['success']) {
                continue;
            }

            try {
                $hotels = $this->normalizeSupplierResponse($response['data'], $supplierName);
                $normalizedHotels = array_merge($normalizedHotels, $hotels);
            } catch (\Exception $e) {
                Log::error("Failed to normalize response from {$supplierName}", [
                    'exception' => $e->getMessage(),
                    'response' => $response['data']
                ]);
            }
        }

        return $normalizedHotels;
    }

    private function normalizeSupplierResponse(array $data, string $supplierName): array
    {
        return match ($supplierName) {
            'SupplierA' => $this->normalizeSupplierA($data, $supplierName),
            'SupplierB' => $this->normalizeSupplierB($data, $supplierName),
            'SupplierC' => $this->normalizeSupplierC($data, $supplierName),
            'SupplierD' => $this->normalizeSupplierD($data, $supplierName),
            default => []
        };
    }

    private function normalizeSupplierA(array $data, string $supplierName): array
    {
        if (!isset($data['results'])) {
            return [];
        }

        $hotels = [];
        foreach ($data['results'] as $hotel) {
            try {
                $hotels[] = new Hotel(
                    name: $hotel['name'] ?? 'Unknown Hotel',
                    location: $hotel['address']['city'] . ', ' . $hotel['address']['country'],
                    price: (float) $hotel['rates']['nightly_rate'],
                    rating: (float) $hotel['amenities']['rating'],
                    lat: (float) $hotel['coordinates']['latitude'],
                    lng: (float) $hotel['coordinates']['longitude'],
                    availableFrom: $hotel['availability']['from'],
                    availableTo: $hotel['availability']['to'],
                    supplier: $supplierName
                );
            } catch (\Exception $e) {
                Log::warning("Skipping invalid hotel from {$supplierName}", [
                    'hotel' => $hotel,
                    'error' => $e->getMessage()
                ]);
            }
        }

        return $hotels;
    }

    private function normalizeSupplierB(array $data, string $supplierName): array
    {
        if (!isset($data['hotels'])) {
            return [];
        }

        $hotels = [];
        foreach ($data['hotels'] as $hotel) {
            try {
                $hotels[] = new Hotel(
                    name: $hotel['hotel_name'] ?? 'Unknown Hotel',
                    location: $hotel['location']['city'] . ', ' . $hotel['location']['country'],
                    price: (float) $hotel['pricing']['price_per_night'],
                    rating: (float) $hotel['details']['star_rating'],
                    lat: (float) $hotel['location']['lat'],
                    lng: (float) $hotel['location']['lng'],
                    availableFrom: $hotel['dates']['check_in'],
                    availableTo: $hotel['dates']['check_out'],
                    supplier: $supplierName
                );
            } catch (\Exception $e) {
                Log::warning("Skipping invalid hotel from {$supplierName}", [
                    'hotel' => $hotel,
                    'error' => $e->getMessage()
                ]);
            }
        }

        return $hotels;
    }

    private function normalizeSupplierC(array $data, string $supplierName): array
    {
        if (!isset($data['accommodations'])) {
            return [];
        }

        $hotels = [];
        foreach ($data['accommodations'] as $hotel) {
            try {
                $hotels[] = new Hotel(
                    name: $hotel['property_name'] ?? 'Unknown Hotel',
                    location: $hotel['address'] ?? 'Unknown Location',
                    price: (float) $hotel['room_rate'],
                    rating: (float) $hotel['rating'],
                    lat: (float) $hotel['geo']['lat'],
                    lng: (float) $hotel['geo']['lon'],
                    availableFrom: $hotel['available_dates']['start'],
                    availableTo: $hotel['available_dates']['end'],
                    supplier: $supplierName
                );
            } catch (\Exception $e) {
                Log::warning("Skipping invalid hotel from {$supplierName}", [
                    'hotel' => $hotel,
                    'error' => $e->getMessage()
                ]);
            }
        }

        return $hotels;
    }

    private function normalizeSupplierD(array $data, string $supplierName): array
    {
        if (!isset($data['data'])) {
            return [];
        }

        $hotels = [];
        foreach ($data['data'] as $hotel) {
            try {
                $hotels[] = new Hotel(
                    name: $hotel['title'] ?? 'Unknown Hotel',
                    location: $hotel['region'] ?? 'Unknown Location',
                    price: (float) $hotel['price_info']['total'],
                    rating: (float) $hotel['review_score'],
                    lat: (float) $hotel['position']['latitude'],
                    lng: (float) $hotel['position']['longitude'],
                    availableFrom: $hotel['date_range']['start'],
                    availableTo: $hotel['date_range']['end'],
                    supplier: $supplierName
                );
            } catch (\Exception $e) {
                Log::warning("Skipping invalid hotel from {$supplierName}", [
                    'hotel' => $hotel,
                    'error' => $e->getMessage()
                ]);
            }
        }

        return $hotels;
    }
} 