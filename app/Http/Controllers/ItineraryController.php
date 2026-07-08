<?php

namespace App\Http\Controllers;

use App\Services\ItineraryService;
use App\Services\TripService;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;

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

    private const CURRENT_USER_ID = 1; // temp: no web auth yet — replace with logged-in user

    private const CATEGORIES = ['Lodging', 'Food', 'Activities', 'Transport'];

    // Show the "add" form
    public function create(int $tripId, TripService $trips)
    {
        return view('itinerary.form', [
            'trip'       => $trips->getTrip($tripId),
            'activity'   => null,                 // null = we're adding
            'categories' => self::CATEGORIES,
        ]);
    }

    // Show the "edit" form, pre-filled
    public function edit(int $tripId, int $id, TripService $trips, ItineraryService $itineraries)
    {
        return view('itinerary.form', [
            'trip'       => $trips->getTrip($tripId),
            'activity'   => $itineraries->getOne($id),   // existing = we're editing
            'categories' => self::CATEGORIES,
        ]);
    }

    // Handle add form submit
    public function store(int $tripId, Request $request, ItineraryService $itineraries, TripService $trips)
    {
        $trip = $trips->getTrip($tripId);
        $data = $this->validated($request, $trip);
        $data['trip_id']    = $tripId;
        $data['created_by'] = self::CURRENT_USER_ID;

        $itineraries->create($data);
        return redirect()->route('itinerary.index', $tripId)->with('status', 'Activity added.');
    }

    // Handle edit form submit
    public function updateActivity(int $tripId, int $id, Request $request, ItineraryService $itineraries, TripService $trips)
    {
        $trip = $trips->getTrip($tripId);
        $itineraries->update($id, $this->validated($request, $trip));
        return redirect()->route('itinerary.index', $tripId)->with('status', 'Activity updated.');
    }

    // Handle delete
    public function destroy(int $tripId, int $id, ItineraryService $itineraries)
    {
        $itineraries->delete($id);
        return redirect()->route('itinerary.index', $tripId)->with('status', 'Activity deleted.');
    }

    // Shared web-side validation (the API doesn't validate, so we guard here)
    private function validated(Request $request, array $trip): array
    {
        return $request->validate([
            'activity'      => 'required|string|max:255',
            'activity_date' => [
                'required',
                'date',
                'after_or_equal:' . $trip['start_date'],
                'before_or_equal:' . $trip['end_date'],
            ],
            'start_time'    => 'nullable',
            'end_time'      => 'nullable',
            'location'      => 'nullable|string|max:255',
            'category'      => 'required|string',
            'notes'         => 'nullable|string',
        ], [
            'activity_date.after_or_equal'  => 'The date must be on or after the trip start (' . $trip['start_date'] . ').',
            'activity_date.before_or_equal' => 'The date must be on or before the trip end (' . $trip['end_date'] . ').',
        ]);
    }
}
