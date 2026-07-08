<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ExpenseService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.travel_buddy_api.base_url');
    }

    public function getExpenses(): array
    {
        $response = Http::acceptJson()
            ->get("{$this->baseUrl}/expenses");

        $response->throw();

        return $response->json();
    }

    public function getExpense(int $id): array
    {
        $response = Http::acceptJson()
            ->get("{$this->baseUrl}/expenses/{$id}");

        $response->throw();

        return $response->json();
    }

    public function getTrips(): array
    {
        $response = Http::acceptJson()
            ->get("{$this->baseUrl}/trips");

        $response->throw();

        return $response->json();
    }

    public function getTrip(int $tripId): array
    {
        $response = Http::acceptJson()
            ->get("{$this->baseUrl}/trips/{$tripId}");

        $response->throw();

        return $response->json();
    }

        public function updateExpense(int $id, array $data): array
    {
        $response = Http::acceptJson()
            ->put("{$this->baseUrl}/expenses/{$id}", $data);

        $response->throw();

        return $response->json();
    }

        public function deleteExpense(int $id): void
    {
        $response = Http::acceptJson()
            ->delete("{$this->baseUrl}/expenses/{$id}");

        $response->throw();
    }
}