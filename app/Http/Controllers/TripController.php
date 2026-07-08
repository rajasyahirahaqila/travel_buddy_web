<?php

namespace App\Http\Controllers;

use App\Services\TripService;
use Illuminate\Http\Request;

class TripController extends Controller
{
    private const CURRENT_USER_ID = 1; // temp: no web auth yet — replace with logged-in user
    private const COVERS = ['beach', 'city', 'mountain', 'sunset'];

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

    public function create()
    {
        return view('trips.create', ['covers' => self::COVERS, 'trip' => null]);
    }

    public function store(Request $request, TripService $trips)
    {
        $data = $request->validate([
            'trip_name'   => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'budget'      => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'cover'       => 'required|in:' . implode(',', self::COVERS),
        ]);

        $data['creator_id'] = self::CURRENT_USER_ID;

        $trips->createTrip($data);
        return redirect()->route('trips.index')->with('status', 'Trip created.');
    }

    public function edit(int $id, TripService $trips)
    {
        return view('trips.create', [
            'covers' => self::COVERS,
            'trip'   => $trips->getTrip($id),   // existing trip = editing
        ]);
    }

    public function update(int $id, Request $request, TripService $trips)
    {
        $data = $request->validate([
            'trip_name'   => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'budget'      => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'cover'       => 'required|in:' . implode(',', self::COVERS),
        ]);

        $trips->updateTrip($id, $data);
        return redirect()->route('trips.show', $id)->with('status', 'Trip updated.');
    }

    public function destroy(int $id, TripService $trips)
    {
        $trips->deleteTrip($id);
        return redirect()->route('trips.index')->with('status', 'Trip deleted.');
    }
}
