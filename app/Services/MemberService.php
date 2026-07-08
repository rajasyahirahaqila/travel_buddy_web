<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class MemberService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.travel_buddy_api.base_url');
    }

    public function getMembers(int $tripId): array
    {
        $response = Http::acceptJson()->get("{$this->baseUrl}/members", ['trip_id' => $tripId]);
        $response->throw();
        return $response->json();
    }

    public function getInvitations(int $tripId): array
    {
        $response = Http::acceptJson()->get("{$this->baseUrl}/invitations", ['trip_id' => $tripId]);
        $response->throw();
        return $response->json();
    }

    public function invite(int $tripId, string $email, int $invitedBy): void
    {
        Http::acceptJson()->post("{$this->baseUrl}/invitations", [
            'trip_id'       => $tripId,
            'invited_by'    => $invitedBy,
            'invitee_email' => $email,
        ])->throw();
    }

    public function removeMember(int $memberId): void
    {
        Http::acceptJson()->delete("{$this->baseUrl}/members/{$memberId}")->throw();
    }
}