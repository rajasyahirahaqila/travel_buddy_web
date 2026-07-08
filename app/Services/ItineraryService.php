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

    public function getOne(int $id): array
    {
        $response = Http::acceptJson()->get("{$this->baseUrl}/itineraries/{$id}");
        $response->throw();
        return $response->json();
    }

    public function create(array $data): void
    {
        Http::acceptJson()->post("{$this->baseUrl}/itineraries", $data)->throw();
    }

    public function update(int $id, array $data): void
    {
        Http::acceptJson()->put("{$this->baseUrl}/itineraries/{$id}", $data)->throw();
    }

    public function delete(int $id): void
    {
        Http::acceptJson()->delete("{$this->baseUrl}/itineraries/{$id}")->throw();
    }
}
