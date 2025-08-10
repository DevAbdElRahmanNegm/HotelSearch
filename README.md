# Multi-Supplier Hotel Search API

A high-performance Laravel API that queries multiple hotel suppliers in parallel, normalizes responses, removes duplicates, and returns filtered and sorted hotel data.

## Overview

This project implements a hotel search API that integrates with 4 mocked external hotel suppliers, processes their responses in parallel, and returns a unified, filtered, and sorted list of available hotels. The system is designed for optimal performance and reliability.

## Features

- **Parallel Supplier Queries**: Queries 4 suppliers simultaneously using Laravel HTTP pool for maximum performance
- **Data Normalization**: Converts different supplier response formats into a unified structure
- **Smart Deduplication**: Removes duplicates by name+location and coordinates, keeping the best price
- **Advanced Filtering**: Filter by location, dates, guest count, and price range
- **Flexible Sorting**: Sort by price (ascending) or rating (descending)
- **Error Resilience**: Continues operation even if some suppliers fail
- **Comprehensive Testing**: Unit and feature tests covering all functionality

## Requirements

- PHP 8.1+
- Laravel 10
- Composer

## Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd HotelSearch
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Run the application**
   ```bash
   php artisan serve
   ```

The API will be available at `http://localhost:8000`

## API Documentation

### Endpoint
```
GET /api/hotels/search
```

### Required Parameters
- `location` (string): Hotel location/destination (min: 2, max: 100 characters)
- `check_in` (date): Check-in date in YYYY-MM-DD format (must be today or future)
- `check_out` (date): Check-out date in YYYY-MM-DD format (must be after check-in)

### Optional Parameters
- `guests` (integer): Number of guests (default: 2, min: 1, max: 10)
- `min_price` (numeric): Minimum price filter (must be >= 0)
- `max_price` (numeric): Maximum price filter (must be >= min_price)
- `sort_by` (string): Sort criteria: "price" or "rating" (default: "price")

### Example Request
```bash
curl "http://localhost:8000/api/hotels/search?location=Paris&check_in=2025-06-15&check_out=2025-06-20&guests=2&min_price=100&max_price=500&sort_by=price"
```

### Example Response
```json
{
  "data": [
    {
      "name": "Budget Paris Inn",
      "location": "Paris, France",
      "price": 120.00,
      "rating": 3.5,
      "lat": 48.8606,
      "lng": 2.3376,
      "available_from": "2025-06-01",
      "available_to": "2025-06-30",
      "supplier": "SupplierC"
    },
    {
      "name": "Grand Paris Hotel",
      "location": "Paris, France",
      "price": 230.00,
      "rating": 4.3,
      "lat": 48.8566,
      "lng": 2.3522,
      "available_from": "2025-06-01",
      "available_to": "2025-06-30",
      "supplier": "SupplierD"
    },
    {
      "name": "Luxury Paris Resort",
      "location": "Paris, France",
      "price": 300.00,
      "rating": 4.8,
      "lat": 48.8584,
      "lng": 2.2945,
      "available_from": "2025-06-01",
      "available_to": "2025-06-30",
      "supplier": "SupplierB"
    }
  ],
  "count": 3,
  "search_params": {
    "location": "Paris",
    "check_in": "2025-06-15",
    "check_out": "2025-06-20",
    "guests": 2,
    "min_price": 100,
    "max_price": 500,
    "sort_by": "price"
  }
}
```

### Error Response
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "location": ["Location is required for hotel search."],
    "check_in": ["Check-in date is required."],
    "check_out": ["Check-out date must be after check-in date."]
  }
}
```

## Architecture & Design Decisions

### Core Components
- **Controller** (`HotelSearchController`): Handles HTTP requests and responses
- **Request Classes** (`HotelSearchRequest`): Input validation and transformation
- **DTOs** (`Hotel`, `HotelSearchParams`): Type-safe data transfer objects
- **Services**: Business logic with single responsibilities
- **Suppliers**: Interface-driven supplier implementations

### Data Flow
1. **Request Validation**: Validate and transform input parameters
2. **Query Suppliers**: Parallel HTTP requests to 4 suppliers using Laravel's HTTP pool
3. **Normalize Data**: Convert different supplier formats to unified Hotel DTOs
4. **Deduplicate**: Remove duplicates keeping the best price
5. **Filter**: Apply price and other criteria filters
6. **Sort**: Order results by price or rating
7. **Response**: Return JSON with hotels, count, and search parameters

### Design Decisions

#### 1. Parallelism & Performance
- **HTTP Pool**: Used Laravel's `Http::pool()` to query all suppliers simultaneously
- **Timeout**: 10-second timeout per request with 2 retries to prevent hanging
- **Non-blocking**: Supplier failures don't block other suppliers or crash the system
- **Memory Efficiency**: Streaming approach for processing large datasets

#### 2. Deduplication Strategy
**Two-phase deduplication approach:**
- **Phase 1**: Group by name + location hash (case-insensitive)
- **Phase 2**: Group by rounded coordinates (111m precision for nearby hotels)
- **Selection Logic**: Lowest price wins, highest rating as tiebreaker

This approach handles cases where:
- Same hotel appears with slightly different names
- Hotels are very close geographically (same building, different entrances)
- Different suppliers provide different pricing for the same property

#### 3. Error Handling & Resilience
- **Graceful Degradation**: System continues working even if suppliers fail
- **Comprehensive Logging**: Failed requests are logged with context
- **Input Validation**: Strict validation with custom error messages
- **Exception Handling**: Try-catch blocks around critical operations

#### 4. Code Structure & Maintainability
- **Single Responsibility**: Each service has one clear purpose
- **Interface-Driven**: Suppliers implement a common interface for extensibility
- **Dependency Injection**: All services are properly injected and testable
- **Type Safety**: Extensive use of PHP 8.1+ features (readonly properties, enums)

### Supplier Integration

The system integrates with 4 mocked suppliers, each with different API formats:

#### Supplier A
- **Endpoint**: `https://api.supplier-a.com/hotels/search`
- **Response Format**: `results` array with nested objects
- **Query Params**: `destination`, `checkin`, `checkout`, `occupancy`

#### Supplier B
- **Endpoint**: `https://api.supplier-b.com/v2/search`
- **Response Format**: `hotels` array with different structure
- **Query Params**: `location`, `arrival_date`, `departure_date`, `guests_count`

#### Supplier C
- **Endpoint**: `https://api.supplier-c.com/hotels`
- **Response Format**: `accommodations` array
- **Query Params**: `city`, `start_date`, `end_date`, `num_guests`

#### Supplier D
- **Endpoint**: `https://api.supplier-d.com/accommodations/search`
- **Response Format**: `data` array with unique field names
- **Query Params**: `q`, `check_in_date`, `check_out_date`, `pax`

### Normalization Logic

Each supplier's response is normalized to the standard Hotel DTO format:
```php
{
    "name": string,
    "location": string,
    "price": float,
    "rating": float,
    "lat": float,
    "lng": float,
    "available_from": string,
    "available_to": string,
    "supplier": string
}
```

## Testing

### Run All Tests
```bash
php artisan test
```

### Run Specific Test Types
```bash
# Unit tests only
php artisan test --testsuite=Unit

# Feature tests only
php artisan test --testsuite=Feature

# Run with coverage
php artisan test --coverage
```

### Test Coverage
- **Unit Tests**: All service classes with edge cases and error scenarios
- **Feature Tests**: Full API integration with mocked HTTP responses
- **Validation Tests**: All input validation rules and error messages
- **Edge Cases**: Empty responses, malformed data, supplier failures

### Test Files
```
tests/
├── Unit/
│   ├── HotelDeduplicationServiceTest.php
│   ├── HotelNormalizationServiceTest.php
│   ├── HotelFilterServiceTest.php
│   └── HotelSortingServiceTest.php
└── Feature/
    └── HotelSearchApiTest.php
```

## Project Structure

```
app/
├── DTOs/
│   ├── Hotel.php                      # Hotel data transfer object
│   └── HotelSearchParams.php          # Search parameters DTO
├── Http/
│   ├── Controllers/
│   │   └── HotelSearchController.php  # Main API controller
│   └── Requests/
│       └── HotelSearchRequest.php     # Input validation
├── Services/
│   ├── HotelSearchService.php         # Main orchestration service
│   ├── HotelNormalizationService.php  # Response normalization
│   ├── HotelDeduplicationService.php  # Duplicate removal
│   ├── HotelFilterService.php         # Filtering logic
│   ├── HotelSortingService.php        # Sorting logic
│   └── Suppliers/
│       ├── SupplierInterface.php      # Supplier contract
│       ├── SupplierA.php              # Supplier A implementation
│       ├── SupplierB.php              # Supplier B implementation
│       ├── SupplierC.php              # Supplier C implementation
│       └── SupplierD.php              # Supplier D implementation
└── Providers/
    └── AppServiceProvider.php         # Service bindings
```

## Configuration

### HTTP Settings
- **Timeout**: 10 seconds per supplier request
- **Retries**: 2 attempts with 100ms delay between retries
- **Concurrent Requests**: All suppliers queried in parallel
- **Connection Pool**: Reused connections for better performance

### Logging
- **Supplier Errors**: Logged at WARNING level
- **System Errors**: Logged at ERROR level
- **Request Context**: Includes search parameters and supplier names

## Performance Optimizations

1. **Parallel Processing**: Reduces total response time from ~40s to ~10s
2. **Efficient Algorithms**: O(n log n) sorting, optimized deduplication
3. **Memory Management**: Streaming approach for large datasets
4. **Caching Ready**: Service architecture supports Redis caching
5. **Database-Free**: No database queries for better performance

## Security Considerations

- **Input Validation**: Comprehensive validation prevents injection attacks
- **Rate Limiting**: Ready for rate limiting implementation
- **Error Information**: Limited error details in production responses
- **Logging**: Secure logging without sensitive data exposure

## Future Enhancements

- **Caching Layer**: Redis caching for frequently searched locations
- **Rate Limiting**: API rate limiting for production use
- **Async Processing**: Queue-based processing for heavy loads
- **Monitoring**: Performance metrics and health checks
- **Geographic Search**: Distance-based search capabilities

## License

MIT License

## Contributing

1. Fork the repository
2. Create a feature branch
3. Write tests for new functionality
4. Ensure all tests pass
5. Submit a pull request

---

**Note**: This implementation uses mocked external APIs for demonstration purposes. In production, you would replace the supplier endpoints with actual API URLs and implement proper authentication.
