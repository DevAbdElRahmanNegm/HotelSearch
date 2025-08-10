<?php

namespace Tests\Unit;

use App\DTOs\Hotel;
use App\Services\HotelSortingService;
use PHPUnit\Framework\TestCase;

class HotelSortingServiceTest extends TestCase
{
    private HotelSortingService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new HotelSortingService();
    }

    public function test_sorts_by_price_ascending()
    {
        $hotels = [
            new Hotel(
                name: 'Expensive Hotel',
                location: 'City A',
                price: 300.0,
                rating: 4.0,
                lat: 0.0,
                lng: 0.0,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierA'
            ),
            new Hotel(
                name: 'Cheap Hotel',
                location: 'City B',
                price: 100.0,
                rating: 3.5,
                lat: 1.0,
                lng: 1.0,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierB'
            ),
            new Hotel(
                name: 'Medium Hotel',
                location: 'City C',
                price: 200.0,
                rating: 4.2,
                lat: 2.0,
                lng: 2.0,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierC'
            )
        ];

        $result = $this->service->sort($hotels, 'price');

        $this->assertEquals('Cheap Hotel', $result[0]->name);
        $this->assertEquals('Medium Hotel', $result[1]->name);
        $this->assertEquals('Expensive Hotel', $result[2]->name);
    }

    public function test_sorts_by_rating_descending()
    {
        $hotels = [
            new Hotel(
                name: 'Low Rating Hotel',
                location: 'City A',
                price: 100.0,
                rating: 2.5,
                lat: 0.0,
                lng: 0.0,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierA'
            ),
            new Hotel(
                name: 'High Rating Hotel',
                location: 'City B',
                price: 200.0,
                rating: 4.8,
                lat: 1.0,
                lng: 1.0,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierB'
            ),
            new Hotel(
                name: 'Medium Rating Hotel',
                location: 'City C',
                price: 150.0,
                rating: 3.7,
                lat: 2.0,
                lng: 2.0,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierC'
            )
        ];

        $result = $this->service->sort($hotels, 'rating');

        $this->assertEquals('High Rating Hotel', $result[0]->name);
        $this->assertEquals('Medium Rating Hotel', $result[1]->name);
        $this->assertEquals('Low Rating Hotel', $result[2]->name);
    }

    public function test_handles_unknown_sort_criteria()
    {
        $hotels = [
            new Hotel(
                name: 'Hotel A',
                location: 'City A',
                price: 200.0,
                rating: 4.0,
                lat: 0.0,
                lng: 0.0,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierA'
            ),
            new Hotel(
                name: 'Hotel B',
                location: 'City B',
                price: 100.0,
                rating: 3.5,
                lat: 1.0,
                lng: 1.0,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierB'
            )
        ];

        $originalOrder = array_map(fn($hotel) => $hotel->name, $hotels);
        $result = $this->service->sort($hotels, 'unknown');
        $resultOrder = array_map(fn($hotel) => $hotel->name, $result);

        // Should maintain original order for unknown sort criteria
        $this->assertEquals($originalOrder, $resultOrder);
    }

    public function test_handles_empty_array()
    {
        $result = $this->service->sort([], 'price');
        $this->assertEmpty($result);
    }
} 