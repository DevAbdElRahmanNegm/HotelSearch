<?php

namespace Tests\Unit;

use App\DTOs\Hotel;
use App\DTOs\HotelSearchParams;
use App\Services\HotelFilterService;
use PHPUnit\Framework\TestCase;

class HotelFilterServiceTest extends TestCase
{
    private HotelFilterService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new HotelFilterService();
    }

    public function test_filters_by_minimum_price()
    {
        $hotels = [
            new Hotel(
                name: 'Cheap Hotel',
                location: 'City A',
                price: 50.0,
                rating: 3.0,
                lat: 0.0,
                lng: 0.0,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierA'
            ),
            new Hotel(
                name: 'Expensive Hotel',
                location: 'City B',
                price: 200.0,
                rating: 4.5,
                lat: 1.0,
                lng: 1.0,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierB'
            )
        ];

        $params = new HotelSearchParams(
            location: 'Test',
            checkIn: '2025-01-01',
            checkOut: '2025-01-10',
            guests: 2,
            minPrice: 100.0
        );

        $result = $this->service->filter($hotels, $params);

        $this->assertCount(1, $result);
        $this->assertEquals('Expensive Hotel', array_values($result)[0]->name);
    }

    public function test_filters_by_maximum_price()
    {
        $hotels = [
            new Hotel(
                name: 'Cheap Hotel',
                location: 'City A',
                price: 50.0,
                rating: 3.0,
                lat: 0.0,
                lng: 0.0,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierA'
            ),
            new Hotel(
                name: 'Expensive Hotel',
                location: 'City B',
                price: 200.0,
                rating: 4.5,
                lat: 1.0,
                lng: 1.0,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierB'
            )
        ];

        $params = new HotelSearchParams(
            location: 'Test',
            checkIn: '2025-01-01',
            checkOut: '2025-01-10',
            guests: 2,
            maxPrice: 100.0
        );

        $result = $this->service->filter($hotels, $params);

        $this->assertCount(1, $result);
        $this->assertEquals('Cheap Hotel', array_values($result)[0]->name);
    }

    public function test_filters_by_price_range()
    {
        $hotels = [
            new Hotel(
                name: 'Too Cheap',
                location: 'City A',
                price: 30.0,
                rating: 2.5,
                lat: 0.0,
                lng: 0.0,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierA'
            ),
            new Hotel(
                name: 'Just Right',
                location: 'City B',
                price: 100.0,
                rating: 4.0,
                lat: 1.0,
                lng: 1.0,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierB'
            ),
            new Hotel(
                name: 'Too Expensive',
                location: 'City C',
                price: 300.0,
                rating: 5.0,
                lat: 2.0,
                lng: 2.0,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierC'
            )
        ];

        $params = new HotelSearchParams(
            location: 'Test',
            checkIn: '2025-01-01',
            checkOut: '2025-01-10',
            guests: 2,
            minPrice: 50.0,
            maxPrice: 200.0
        );

        $result = $this->service->filter($hotels, $params);

        $this->assertCount(1, $result);
        $this->assertEquals('Just Right', array_values($result)[0]->name);
    }

    public function test_returns_all_hotels_when_no_price_filters()
    {
        $hotels = [
            new Hotel(
                name: 'Hotel A',
                location: 'City A',
                price: 50.0,
                rating: 3.0,
                lat: 0.0,
                lng: 0.0,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierA'
            ),
            new Hotel(
                name: 'Hotel B',
                location: 'City B',
                price: 200.0,
                rating: 4.5,
                lat: 1.0,
                lng: 1.0,
                availableFrom: '2025-01-01',
                availableTo: '2025-01-10',
                supplier: 'SupplierB'
            )
        ];

        $params = new HotelSearchParams(
            location: 'Test',
            checkIn: '2025-01-01',
            checkOut: '2025-01-10',
            guests: 2
        );

        $result = $this->service->filter($hotels, $params);

        $this->assertCount(2, $result);
    }
} 