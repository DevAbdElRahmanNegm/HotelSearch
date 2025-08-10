<?php

namespace Tests\Unit;

use App\DTOs\Hotel;
use App\Services\HotelDeduplicationService;
use PHPUnit\Framework\TestCase;

class HotelDeduplicationServiceTest extends TestCase
{
    private HotelDeduplicationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new HotelDeduplicationService();
    }

    public function test_removes_duplicate_hotels_by_name_and_location()
    {
        $hotels = [
            new Hotel(
                name: 'Grand Hotel',
                location: 'Paris, France',
                price: 200.0,
                rating: 4.5,
                lat: 48.8566,
                lng: 2.3522,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierA'
            ),
            new Hotel(
                name: 'Grand Hotel',
                location: 'Paris, France',
                price: 180.0, // Lower price
                rating: 4.3,
                lat: 48.8566,
                lng: 2.3522,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierB'
            )
        ];

        $result = $this->service->deduplicate($hotels);

        $this->assertCount(1, $result);
        $this->assertEquals(180.0, $result[0]->price);
        $this->assertEquals('SupplierB', $result[0]->supplier);
    }

    public function test_removes_duplicate_hotels_by_coordinates()
    {
        $hotels = [
            new Hotel(
                name: 'Hotel Alpha',
                location: 'London, UK',
                price: 150.0,
                rating: 4.2,
                lat: 51.5074,
                lng: -0.1278,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierA'
            ),
            new Hotel(
                name: 'Hotel Beta', // Different name
                location: 'London, UK',
                price: 120.0, // Lower price
                rating: 4.0,
                lat: 51.507, // Same location (rounded)
                lng: -0.128,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierB'
            )
        ];

        $result = $this->service->deduplicate($hotels);

        $this->assertCount(1, $result);
        $this->assertEquals(120.0, $result[0]->price);
        $this->assertEquals('Hotel Beta', $result[0]->name);
    }

    public function test_prefers_higher_rating_when_prices_are_equal()
    {
        $hotels = [
            new Hotel(
                name: 'Equal Price Hotel',
                location: 'Rome, Italy',
                price: 100.0,
                rating: 4.0,
                lat: 41.9028,
                lng: 12.4964,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierA'
            ),
            new Hotel(
                name: 'Equal Price Hotel',
                location: 'Rome, Italy',
                price: 100.0,
                rating: 4.5, // Higher rating
                lat: 41.9028,
                lng: 12.4964,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierB'
            )
        ];

        $result = $this->service->deduplicate($hotels);

        $this->assertCount(1, $result);
        $this->assertEquals(4.5, $result[0]->rating);
        $this->assertEquals('SupplierB', $result[0]->supplier);
    }

    public function test_keeps_unique_hotels()
    {
        $hotels = [
            new Hotel(
                name: 'Hotel One',
                location: 'Madrid, Spain',
                price: 80.0,
                rating: 3.8,
                lat: 40.4168,
                lng: -3.7038,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierA'
            ),
            new Hotel(
                name: 'Hotel Two',
                location: 'Barcelona, Spain',
                price: 90.0,
                rating: 4.1,
                lat: 41.3851,
                lng: 2.1734,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierB'
            )
        ];

        $result = $this->service->deduplicate($hotels);

        $this->assertCount(2, $result);
    }

    public function test_handles_empty_array()
    {
        $result = $this->service->deduplicate([]);
        $this->assertEmpty($result);
    }
} 