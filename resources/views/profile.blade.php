@extends('layouts.app')

@section('content')
@php
    $avatarId = old('avatar_id', $user['avatar_id'] ?? 0);
    $avatarId = (int) $avatarId;
    $initial = strtoupper(substr($user['name'] ?? 'U', 0, 1));
@endphp

<div class="mb-6">
    <h1 class="text-2xl font-bold">Profile</h1>
    <p class="text-slate-500 mt-1">View and update your account details.</p>
</div>

@if (session('status'))
<div class="bg-green-50 text-green-700 px-4 py-3 rounded-lg mb-6">
    {{ session('status') }}
</div>
@endif

@if (session('error'))
<div class="bg-red-50 text-red-700 px-4 py-3 rounded-lg mb-6">
    {{ session('error') }}
</div>
@endif

@if ($error)
<div class="bg-red-50 text-red-700 px-4 py-3 rounded-lg mb-6">
    {{ $error }}
</div>
@endif

<div class="grid gap-6 lg:grid-cols-3">
    <div class="bg-white border border-slate-200 rounded-xl p-6">
        <div class="flex flex-col items-center text-center">
            @if ($avatarId >= 1 && $avatarId <= 8)
                <img
                    src="{{ asset('avatars/avatar_' . $avatarId . '.png') }}"
                    alt="Avatar"
                    class="h-28 w-28 rounded-full object-cover border-4 border-indigo-100"
                >
            @else
                <div class="h-28 w-28 rounded-full bg-indigo-600 text-white flex items-center justify-center text-4xl font-bold">
                    {{ $initial }}
                </div>
            @endif

            <h2 class="text-xl font-bold mt-4">{{ $user['name'] ?? 'User' }}</h2>
            <p class="text-slate-500 text-sm">{{ $user['email'] ?? '' }}</p>

            <form method="POST" action="{{ route('logout') }}" class="mt-6">
                @csrf
                <button
                    type="submit"
                    onclick="return confirm('Are you sure you want to log out?')"
                    class="px-4 py-2 rounded-lg bg-red-50 text-red-600 font-medium hover:bg-red-100"
                >
                    Log Out
                </button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl p-6">
        <h2 class="text-xl font-bold mb-4">Edit Profile</h2>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Name</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $user['name'] ?? '') }}"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-2 focus:border-indigo-500 outline-none"
                >
                @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input
                    type="email"
                    value="{{ $user['email'] ?? '' }}"
                    disabled
                    class="w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-2 text-slate-500"
                >
                <p class="text-xs text-slate-400 mt-1">Email cannot be edited here.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Phone</label>
                <input
                    type="text"
                    name="phone"
                    value="{{ old('phone', $user['phone'] ?? '') }}"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2 focus:border-indigo-500 outline-none"
                    placeholder="Optional"
                >
                @error('phone')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-3">Choose Avatar</label>

                <div class="grid grid-cols-4 sm:grid-cols-8 gap-4">
                    @for ($i = 1; $i <= 8; $i++)
                        <label class="cursor-pointer">
                            <input
                                type="radio"
                                name="avatar_id"
                                value="{{ $i }}"
                                class="sr-only peer"
                                {{ (int) old('avatar_id', $user['avatar_id'] ?? 0) === $i ? 'checked' : '' }}
                            >

                            <img
                                src="{{ asset('avatars/avatar_' . $i . '.png') }}"
                                alt="Avatar {{ $i }}"
                                class="h-16 w-16 rounded-full object-cover border-4 border-transparent peer-checked:border-indigo-600"
                            >
                        </label>
                    @endfor
                </div>

                @error('avatar_id')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2">
                <button
                    type="submit"
                    class="px-5 py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700"
                >
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection