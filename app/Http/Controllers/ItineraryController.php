<?php

namespace App\Http\Controllers;

use App\Services\ItineraryService;
use App\Services\TripService;
use Illuminate\Support\Carbon;

class ItineraryController extends Controller
{
    public function index(int $tripId, ItineraryService $itineraryService, TripService $tripService)
    {
        try {
            $trip = $tripService->getTrip($tripId);
            $activities = $itineraryService->getForTrip($tripId);

            // Sort by date, then start time.
            usort($activities, function ($a, $b) {
                return [$a['activity_date'], $a['start_time']]
                   <=> [$b['activity_date'], $b['start_time']];
            });

            // Group into buckets keyed by date.
            $grouped = [];
            foreach ($activities as $activity) {
                $grouped[$activity['activity_date']][] = $activity;
            }

            return view('itinerary.index', [
                'trip'    => $trip,
                'grouped' => $grouped,
                'error'   => null,
            ]);
        } catch (\Throwable $e) {
            return view('itinerary.index', [
                'trip'    => null,
                'grouped' => [],
                'error'   => 'Could not load the itinerary. Is the API running?',
            ]);
        }
    }
}