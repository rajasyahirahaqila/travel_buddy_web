<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use App\Services\TripService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    public function index(TripService $tripService, AuthService $authService)
    {
        $token = session('auth_token');

        if (!$token) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        $error = null;
        $trips = [];
        $invitations = [];

        try {
            $trips = $tripService->getTrips();
        } catch (\Throwable $e) {
            $error = 'Could not load trips from API.';
        }

        try {
            $invitations = $authService->getMyInvitations($token);
        } catch (\Throwable $e) {
            $invitations = [];
        }

        $budgetWarnings = collect($trips)->filter(function ($trip) {
            $budget = (float) ($trip['budget'] ?? 0);
            $spent = (float) ($trip['total_spent'] ?? 0);

            if ($budget <= 0) {
                return false;
            }

            return ($spent / $budget) >= 0.8;
        })->values()->all();

        $upcomingTrips = collect($trips)->filter(function ($trip) {
            if (empty($trip['start_date'])) {
                return false;
            }

            $startDate = Carbon::parse($trip['start_date'])->startOfDay();
            $today = Carbon::today();
            $daysUntil = $today->diffInDays($startDate, false);

            return $daysUntil >= 0 && $daysUntil <= 7;
        })->values()->all();

        return view('alerts', [
            'budgetWarnings' => $budgetWarnings,
            'upcomingTrips' => $upcomingTrips,
            'invitations' => $invitations,
            'error' => $error,
        ]);
    }

    public function respondInvitation(Request $request, AuthService $authService)
    {
        $token = session('auth_token');

        if (!$token) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        $data = $request->validate([
            'invitation_id' => 'required|integer',
            'action' => 'required|in:accept,decline',
        ]);

        try {
            $authService->respondInvitation(
                $token,
                (int) $data['invitation_id'],
                $data['action']
            );

            $message = $data['action'] === 'accept'
                ? 'Invitation accepted. You joined the trip!'
                : 'Invitation declined.';

            return redirect()->route('alerts')->with('status', $message);
        } catch (\Throwable $e) {
            return redirect()
                ->route('alerts')
                ->with('error', 'Could not respond to invitation. Please try again.');
        }
    }
}