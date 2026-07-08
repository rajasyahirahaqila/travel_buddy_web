<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ItineraryService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.travel_buddy_api.base_url');
    }

    public function getForTrip(int $tripId): array
    {
        $response = Http::acceptJson()->get("{$this->baseUrl}/itineraries", [
            'trip_id' => $tripId,
        ]);
        $response->throw();
        return $response->json();
    }
}