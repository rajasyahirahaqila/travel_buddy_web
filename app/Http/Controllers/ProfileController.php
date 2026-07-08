<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(AuthService $authService)
    {
        $token = session('auth_token');

        if (!$token) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        try {
            $user = $authService->me($token);

            session(['auth_user' => $user]);

            return view('profile', [
                'user' => $user,
                'error' => null,
            ]);
        } catch (\Throwable $e) {
            return view('profile', [
                'user' => session('auth_user'),
                'error' => 'Could not load profile from API.',
            ]);
        }
    }

    public function update(Request $request, AuthService $authService)
    {
        $token = session('auth_token');

        if (!$token) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'avatar_id' => 'nullable|integer|min:0|max:8',
        ]);

        try {
            $updatedUser = $authService->updateProfile($token, $data);

            session(['auth_user' => $updatedUser]);

            return redirect()
                ->route('profile')
                ->with('status', 'Profile updated successfully.');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Could not update profile. Please try again.');
        }
    }
}