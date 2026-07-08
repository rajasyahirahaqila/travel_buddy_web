<?php

namespace App\Http\Controllers;

use App\Services\MemberService;
use App\Services\TripService;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    // Temporary: web app has no auth yet, so we act as Maya (user id 1).
    // Replace with the logged-in user's id once web auth is built.
    private const CURRENT_USER_ID = 1;

    public function index(int $tripId, MemberService $members, TripService $trips)
    {
        try {
            return view('members.index', [
                'trip'        => $trips->getTrip($tripId),
                'members'     => $members->getMembers($tripId),
                'invitations' => $members->getInvitations($tripId),
                'error'       => null,
            ]);
        } catch (\Throwable $e) {
            return view('members.index', [
                'trip' => null, 'members' => [], 'invitations' => [],
                'error' => 'Could not load members. Is the API running?',
            ]);
        }
    }

    public function invite(int $tripId, Request $request, MemberService $members)
    {
        $request->validate(['invitee_email' => 'required|email']);

        try {
            $members->invite($tripId, $request->invitee_email, self::CURRENT_USER_ID);
            return back()->with('status', 'Invitation sent to ' . $request->invitee_email);
        } catch (\Throwable $e) {
            return back()->with('error', 'Could not send the invitation. Try again.');
        }
    }

    public function removeMember(int $tripId, int $memberId, MemberService $members)
    {
        try {
            $members->removeMember($memberId);
            return back()->with('status', 'Member removed.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Could not remove that member.');
        }
    }
}