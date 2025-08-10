<?php

namespace App\Http\Requests;

use App\DTOs\HotelSearchParams;
use Illuminate\Foundation\Http\FormRequest;

class HotelSearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'location' => 'required|string|min:2|max:100',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'nullable|integer|min:1|max:10',
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0|gte:min_price',
            'sort_by' => 'nullable|string|in:price,rating'
        ];
    }

    public function messages(): array
    {
        return [
            'location.required' => 'Location is required for hotel search.',
            'check_in.required' => 'Check-in date is required.',
            'check_in.after_or_equal' => 'Check-in date must be today or in the future.',
            'check_out.required' => 'Check-out date is required.',
            'check_out.after' => 'Check-out date must be after check-in date.',
            'guests.min' => 'Number of guests must be at least 1.',
            'guests.max' => 'Number of guests cannot exceed 10.',
            'min_price.min' => 'Minimum price cannot be negative.',
            'max_price.gte' => 'Maximum price must be greater than or equal to minimum price.',
            'sort_by.in' => 'Sort by must be either "price" or "rating".'
        ];
    }

    public function toSearchParams(): HotelSearchParams
    {
        return new HotelSearchParams(
            location: $this->validated('location'),
            checkIn: $this->validated('check_in'),
            checkOut: $this->validated('check_out'),
            guests: $this->validated('guests', 2),
            minPrice: $this->validated('min_price'),
            maxPrice: $this->validated('max_price'),
            sortBy: $this->validated('sort_by', 'price')
        );
    }
} 