<?php

namespace App\Http\Controllers;

use App\Services\TripService;

class TripController extends Controller
{
    public function index(TripService $tripService)
    {
        try {
            $trips = $tripService->getTrips();
            return view('trips.index', ['trips' => $trips, 'error' => null]);
        } catch (\Throwable $e) {
            return view('trips.index', [
                'trips' => [],
                'error' => 'Could not reach the API. Is travel_buddy_api running on port 8000?',
            ]);
        }
    }

    public function show(int $id, TripService $tripService)
    {
        try {
            $trip = $tripService->getTrip($id);
            return view('trips.show', ['trip' => $trip, 'error' => null]);
        } catch (\Throwable $e) {
            return view('trips.show', [
                'trip' => null,
                'error' => 'Could not load this trip. Is the API running?',
            ]);
        }
    }
}
