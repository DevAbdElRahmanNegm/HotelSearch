<?php

namespace Tests\Unit;

use App\Services\HotelNormalizationService;
use PHPUnit\Framework\TestCase;

class HotelNormalizationServiceTest extends TestCase
{
    private HotelNormalizationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new HotelNormalizationService();
    }

    public function test_normalizes_supplier_a_response()
    {
        $supplierResponses = [
            'SupplierA' => [
                'success' => true,
                'data' => [
                    'results' => [
                        [
                            'name' => 'Luxury Resort',
                            'address' => [
                                'city' => 'Miami',
                                'country' => 'USA'
                            ],
                            'rates' => [
                                'nightly_rate' => 299.99
                            ],
                            'amenities' => [
                                'rating' => 4.8
                            ],
                            'coordinates' => [
                                'latitude' => 25.7617,
                                'longitude' => -80.1918
                            ],
                            'availability' => [
                                'from' => '2025-06-01',
                                'to' => '2025-06-30'
                            ]
                        ]
                    ]
                ]
            ]
        ];

        $result = $this->service->normalizeSupplierResponses($supplierResponses);

        $this->assertCount(1, $result);
        $this->assertEquals('Luxury Resort', $result[0]->name);
        $this->assertEquals('Miami, USA', $result[0]->location);
        $this->assertEquals(299.99, $result[0]->price);
        $this->assertEquals(4.8, $result[0]->rating);
        $this->assertEquals(25.7617, $result[0]->lat);
        $this->assertEquals(-80.1918, $result[0]->lng);
        $this->assertEquals('SupplierA', $result[0]->supplier);
    }

    public function test_normalizes_supplier_b_response()
    {
        $supplierResponses = [
            'SupplierB' => [
                'success' => true,
                'data' => [
                    'hotels' => [
                        [
                            'hotel_name' => 'City Center Hotel',
                            'location' => [
                                'city' => 'New York',
                                'country' => 'USA',
                                'lat' => 40.7128,
                                'lng' => -74.0060
                            ],
                            'pricing' => [
                                'price_per_night' => 150.00
                            ],
                            'details' => [
                                'star_rating' => 4.2
                            ],
                            'dates' => [
                                'check_in' => '2025-07-01',
                                'check_out' => '2025-07-10'
                            ]
                        ]
                    ]
                ]
            ]
        ];

        $result = $this->service->normalizeSupplierResponses($supplierResponses);

        $this->assertCount(1, $result);
        $this->assertEquals('City Center Hotel', $result[0]->name);
        $this->assertEquals('New York, USA', $result[0]->location);
        $this->assertEquals(150.00, $result[0]->price);
        $this->assertEquals(4.2, $result[0]->rating);
        $this->assertEquals('SupplierB', $result[0]->supplier);
    }

    public function test_skips_failed_supplier_responses()
    {
        $supplierResponses = [
            'SupplierA' => [
                'success' => false,
                'error' => 'HTTP 500'
            ],
            'SupplierB' => [
                'success' => true,
                'data' => [
                    'hotels' => [
                        [
                            'hotel_name' => 'Valid Hotel',
                            'location' => [
                                'city' => 'Boston',
                                'country' => 'USA',
                                'lat' => 42.3601,
                                'lng' => -71.0589
                            ],
                            'pricing' => [
                                'price_per_night' => 200.00
                            ],
                            'details' => [
                                'star_rating' => 4.0
                            ],
                            'dates' => [
                                'check_in' => '2025-08-01',
                                'check_out' => '2025-08-10'
                            ]
                        ]
                    ]
                ]
            ]
        ];

        $result = $this->service->normalizeSupplierResponses($supplierResponses);

        $this->assertCount(1, $result);
        $this->assertEquals('Valid Hotel', $result[0]->name);
        $this->assertEquals('SupplierB', $result[0]->supplier);
    }

    public function test_handles_missing_data_gracefully()
    {
        $supplierResponses = [
            'SupplierA' => [
                'success' => true,
                'data' => [
                    'results' => [
                        [
                            // Missing name - should default to 'Unknown Hotel'
                            'address' => [
                                'city' => 'Unknown',
                                'country' => 'Unknown'
                            ],
                            'rates' => [
                                'nightly_rate' => 100.00
                            ],
                            'amenities' => [
                                'rating' => 3.0
                            ],
                            'coordinates' => [
                                'latitude' => 0.0,
                                'longitude' => 0.0
                            ],
                            'availability' => [
                                'from' => '2025-01-01',
                                'to' => '2025-01-10'
                            ]
                        ]
                    ]
                ]
            ]
        ];

        $result = $this->service->normalizeSupplierResponses($supplierResponses);

        $this->assertCount(1, $result);
        $this->assertEquals('Unknown Hotel', $result[0]->name);
    }

    public function test_handles_empty_responses()
    {
        $supplierResponses = [];

        $result = $this->service->normalizeSupplierResponses($supplierResponses);

        $this->assertEmpty($result);
    }
} 