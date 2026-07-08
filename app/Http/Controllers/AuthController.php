<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request, AuthService $authService)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        try {
            $result = $authService->login($data);

            session([
                'auth_token' => $result['token'] ?? null,
                'auth_user' => $result['user'] ?? null,
            ]);

            return redirect()->route('home')->with('status', 'Welcome back!');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Login failed. Please check your email and password.');
        }
    }

    public function register(Request $request, AuthService $authService)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:30',
            'password' => 'required|string|min:6',
        ]);

        try {
            $authService->register($data);

            return redirect()
                ->route('login')
                ->with('status', 'Account created. Please log in.');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Sign up failed. The email may already be used.');
        }
    }

    public function logout(AuthService $authService)
    {
        $authService->logout(session('auth_token'));

        session()->forget(['auth_token', 'auth_user']);

        return redirect()->route('login')->with('status', 'You have logged out.');
    }
}
