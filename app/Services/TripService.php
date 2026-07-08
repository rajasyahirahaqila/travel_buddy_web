<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TripService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.travel_buddy_api.base_url');
    }

    public function getTrips(): array
    {
        $response = Http::acceptJson()->get("{$this->baseUrl}/trips");
        $response->throw(); // raises an error if the API returned 4xx/5xx
        return $response->json();
    }

    public function getTrip(int $id): array
    {
        $response = Http::acceptJson()->get("{$this->baseUrl}/trips/{$id}");
        $response->throw();
        return $response->json();
    }

    public function createTrip(array $data): void
    {
        Http::acceptJson()->post("{$this->baseUrl}/trips", $data)->throw();
    }

    public function updateTrip(int $id, array $data): void
    {
        Http::acceptJson()->put("{$this->baseUrl}/trips/{$id}", $data)->throw();
    }

    public function deleteTrip(int $id): void
    {
        Http::acceptJson()->delete("{$this->baseUrl}/trips/{$id}")->throw();
    }
}
