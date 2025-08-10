<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HotelSearchApiTest extends TestCase
{
    public function test_successful_hotel_search_with_required_params()
    {
        Http::fake([
            '*api.supplier-a.com*' => Http::response([
                'results' => [
                    [
                        'name' => 'Grand Paris Hotel',
                        'address' => [
                            'city' => 'Paris',
                            'country' => 'France'
                        ],
                        'rates' => [
                            'nightly_rate' => 250.00
                        ],
                        'amenities' => [
                            'rating' => 4.5
                        ],
                        'coordinates' => [
                            'latitude' => 48.8566,
                            'longitude' => 2.3522
                        ],
                        'availability' => [
                            'from' => '2025-06-01',
                            'to' => '2025-06-30'
                        ]
                    ]
                ]
            ], 200),
            '*api.supplier-b.com*' => Http::response([
                'hotels' => [
                    [
                        'hotel_name' => 'Luxury Paris Resort',
                        'location' => [
                            'city' => 'Paris',
                            'country' => 'France',
                            'lat' => 48.8584,
                            'lng' => 2.2945
                        ],
                        'pricing' => [
                            'price_per_night' => 300.00
                        ],
                        'details' => [
                            'star_rating' => 4.8
                        ],
                        'dates' => [
                            'check_in' => '2025-06-01',
                            'check_out' => '2025-06-30'
                        ]
                    ]
                ]
            ], 200),
            '*api.supplier-c.com*' => Http::response([
                'accommodations' => [
                    [
                        'property_name' => 'Budget Paris Inn',
                        'address' => 'Paris, France',
                        'room_rate' => 120.00,
                        'rating' => 3.5,
                        'geo' => [
                            'lat' => 48.8606,
                            'lon' => 2.3376
                        ],
                        'available_dates' => [
                            'start' => '2025-06-01',
                            'end' => '2025-06-30'
                        ]
                    ]
                ]
            ], 200),
            '*api.supplier-d.com*' => Http::response([
                'data' => [
                    [
                        'title' => 'Grand Paris Hotel',
                        'region' => 'Paris, France',
                        'price_info' => [
                            'total' => 230.00
                        ],
                        'review_score' => 4.3,
                        'position' => [
                            'latitude' => 48.8566,
                            'longitude' => 2.3522
                        ],
                        'date_range' => [
                            'start' => '2025-06-01',
                            'end' => '2025-06-30'
                        ]
                    ]
                ]
            ], 200)
        ]);

        $checkIn = now()->addDays(30)->format('Y-m-d');
        $checkOut = now()->addDays(35)->format('Y-m-d');

        $response = $this->getJson('/api/hotels/search?' . http_build_query([
            'location' => 'Paris',
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guests' => 2
        ]));

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'name',
                        'location',
                        'price',
                        'rating',
                        'lat',
                        'lng',
                        'available_from',
                        'available_to',
                        'supplier'
                    ]
                ],
                'count',
                'search_params'
            ]);

        $data = $response->json('data');
        
        $this->assertCount(3, $data);
        
        $grandParis = collect($data)->firstWhere('name', 'Grand Paris Hotel');
        $this->assertNotNull($grandParis);
        $this->assertEquals(230.00, $grandParis['price']);
        $this->assertEquals('SupplierD', $grandParis['supplier']);
    }

    public function test_hotel_search_with_price_filtering()
    {
        Http::fake([
            '*api.supplier-a.com*' => Http::response(['results' => []], 200),
            '*api.supplier-b.com*' => Http::response([
                'hotels' => [
                    [
                        'hotel_name' => 'Expensive Hotel',
                        'location' => [
                            'city' => 'London',
                            'country' => 'UK',
                            'lat' => 51.5074,
                            'lng' => -0.1278
                        ],
                        'pricing' => [
                            'price_per_night' => 500.00
                        ],
                        'details' => [
                            'star_rating' => 5.0
                        ],
                        'dates' => [
                            'check_in' => '2025-06-01',
                            'check_out' => '2025-06-30'
                        ]
                    ]
                ]
            ], 200),
            '*api.supplier-c.com*' => Http::response(['accommodations' => []], 200),
            '*api.supplier-d.com*' => Http::response(['data' => []], 200)
        ]);

        $checkIn = now()->addDays(30)->format('Y-m-d');
        $checkOut = now()->addDays(35)->format('Y-m-d');

        $response = $this->getJson('/api/hotels/search?' . http_build_query([
            'location' => 'London',
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guests' => 2,
            'max_price' => 300.00
        ]));

        $response->assertStatus(200);
        $data = $response->json('data');
        
        $this->assertCount(0, $data);
    }

    public function test_hotel_search_with_sorting()
    {
        Http::fake([
            '*api.supplier-a.com*' => Http::response([
                'results' => [
                    [
                        'name' => 'Mid Price Hotel',
                        'address' => [
                            'city' => 'Madrid',
                            'country' => 'Spain'
                        ],
                        'rates' => [
                            'nightly_rate' => 200.00
                        ],
                        'amenities' => [
                            'rating' => 4.0
                        ],
                        'coordinates' => [
                            'latitude' => 40.4168,
                            'longitude' => -3.7038
                        ],
                        'availability' => [
                            'from' => '2025-06-01',
                            'to' => '2025-06-30'
                        ]
                    ]
                ]
            ], 200),
            '*api.supplier-b.com*' => Http::response([
                'hotels' => [
                    [
                        'hotel_name' => 'Cheap Hotel',
                        'location' => [
                            'city' => 'Madrid',
                            'country' => 'Spain',
                            'lat' => 40.4200,
                            'lng' => -3.7000
                        ],
                        'pricing' => [
                            'price_per_night' => 100.00
                        ],
                        'details' => [
                            'star_rating' => 3.5
                        ],
                        'dates' => [
                            'check_in' => '2025-06-01',
                            'check_out' => '2025-06-30'
                        ]
                    ]
                ]
            ], 200),
            '*api.supplier-c.com*' => Http::response(['accommodations' => []], 200),
            '*api.supplier-d.com*' => Http::response(['data' => []], 200)
        ]);

        $checkIn = now()->addDays(30)->format('Y-m-d');
        $checkOut = now()->addDays(35)->format('Y-m-d');

        $response = $this->getJson('/api/hotels/search?' . http_build_query([
            'location' => 'Madrid',
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guests' => 2,
            'sort_by' => 'price'
        ]));

        $response->assertStatus(200);
        $data = $response->json('data');
        
        $this->assertCount(2, $data);
        $this->assertEquals('Cheap Hotel', $data[0]['name']);
        $this->assertEquals('Mid Price Hotel', $data[1]['name']);
    }

    public function test_validation_errors_for_missing_required_fields()
    {
        $response = $this->getJson('/api/hotels/search');

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['location', 'check_in', 'check_out']);
    }

    public function test_validation_errors_for_invalid_date_range()
    {
        $checkIn = now()->addDays(35)->format('Y-m-d');
        $checkOut = now()->addDays(30)->format('Y-m-d');

        $response = $this->getJson('/api/hotels/search?' . http_build_query([
            'location' => 'Barcelona',
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guests' => 2
        ]));

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['check_out']);
    }

    public function test_handles_supplier_failures_gracefully()
    {
        Http::fake([
            '*api.supplier-a.com*' => Http::response([], 500),
            '*api.supplier-b.com*' => Http::response([
                'hotels' => [
                    [
                        'hotel_name' => 'Working Hotel',
                        'location' => [
                            'city' => 'Rome',
                            'country' => 'Italy',
                            'lat' => 41.9028,
                            'lng' => 12.4964
                        ],
                        'pricing' => [
                            'price_per_night' => 180.00
                        ],
                        'details' => [
                            'star_rating' => 4.2
                        ],
                        'dates' => [
                            'check_in' => '2025-06-01',
                            'check_out' => '2025-06-30'
                        ]
                    ]
                ]
            ], 200),
            '*api.supplier-c.com*' => Http::response(['accommodations' => []], 200),
            '*api.supplier-d.com*' => Http::response(['data' => []], 200)
        ]);

        $checkIn = now()->addDays(30)->format('Y-m-d');
        $checkOut = now()->addDays(35)->format('Y-m-d');

        $response = $this->getJson('/api/hotels/search?' . http_build_query([
            'location' => 'Rome',
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guests' => 2
        ]));

        $response->assertStatus(200);
        $data = $response->json('data');
        
        $this->assertCount(1, $data);
        $this->assertEquals('Working Hotel', $data[0]['name']);
    }
} 