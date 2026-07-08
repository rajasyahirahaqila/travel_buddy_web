<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AuthService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.travel_buddy_api.base_url');
    }

    public function register(array $data): array
    {
        $response = Http::acceptJson()->post("{$this->baseUrl}/register", $data);
        $response->throw();

        return $response->json();
    }

    public function login(array $data): array
    {
        $response = Http::acceptJson()->post("{$this->baseUrl}/login", $data);
        $response->throw();

        return $response->json();
    }

    public function me(string $token): array
    {
        $response = Http::acceptJson()
            ->withToken($token)
            ->get("{$this->baseUrl}/me");

        $response->throw();

        return $response->json();
    }

    public function updateProfile(string $token, array $data): array
{
    $response = Http::acceptJson()
        ->withToken($token)
        ->put("{$this->baseUrl}/me", $data);

    $response->throw();

    return $response->json();
}

public function getMyInvitations(string $token): array
{
    $response = Http::acceptJson()
        ->withToken($token)
        ->get("{$this->baseUrl}/invitations/mine");

    $response->throw();

    return $response->json();
}

public function respondInvitation(string $token, int $invitationId, string $action): array
{
    $response = Http::acceptJson()
        ->withToken($token)
        ->post("{$this->baseUrl}/invitations/respond", [
            'invitation_id' => $invitationId,
            'action' => $action,
        ]);

    $response->throw();

    return $response->json();
}

    public function logout(?string $token): void
    {
        if (!$token) {
            return;
        }

        Http::acceptJson()
            ->withToken($token)
            ->post("{$this->baseUrl}/logout");
    }
}