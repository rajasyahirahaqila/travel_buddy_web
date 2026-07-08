<?php

namespace App\Http\Controllers;

use App\Services\TripService;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index(TripService $tripService)
    {
        try {
            $trips = $tripService->getTrips();

            $totalTrips = count($trips);
            $totalBudget = collect($trips)->sum(fn ($trip) => (float) ($trip['budget'] ?? 0));
            $totalSpent = collect($trips)->sum(fn ($trip) => (float) ($trip['total_spent'] ?? 0));

            $today = Carbon::today();

            $trips = collect($trips)->map(function ($trip) use ($today) {
                $startDate = !empty($trip['start_date']) ? Carbon::parse($trip['start_date']) : null;
                $endDate = !empty($trip['end_date']) ? Carbon::parse($trip['end_date']) : null;

                if ($startDate && $endDate && $today->between($startDate, $endDate)) {
                    $trip['status'] = 'Active';
                } elseif ($startDate && $today->lt($startDate)) {
                    $trip['status'] = 'Upcoming';
                } else {
                    $trip['status'] = 'Past';
                }

                return $trip;
            })->values()->all();

            return view('home', [
                'trips' => $trips,
                'totalTrips' => $totalTrips,
                'totalBudget' => $totalBudget,
                'totalSpent' => $totalSpent,
                'error' => null,
            ]);
        } catch (\Throwable $e) {
            return view('home', [
                'trips' => [],
                'totalTrips' => 0,
                'totalBudget' => 0,
                'totalSpent' => 0,
                'error' => 'Could not reach the API. Is travel_buddy_api running on port 8000?',
            ]);
        }
    }
}