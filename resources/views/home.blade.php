@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">Home</h1>
    <p class="text-slate-500 mt-1">
        Welcome back{{ session('auth_user.name') ? ', ' . session('auth_user.name') : '' }}.
    </p>
</div>

@if (session('status'))
<div class="bg-green-50 text-green-700 px-4 py-3 rounded-lg mb-6">
    {{ session('status') }}
</div>
@endif

@if ($error)
<div class="bg-red-50 text-red-700 px-4 py-3 rounded-lg mb-6">
    {{ $error }}
</div>
@endif

<div class="bg-indigo-600 text-white rounded-xl p-6 mb-6">
    <h2 class="text-2xl font-bold mb-2">Plan your next group trip</h2>
    <p class="text-indigo-100 mb-4">
        Create trips, manage expenses, and travel better together.
    </p>

    <a href="{{ route('trips.create') }}"
       class="inline-block px-4 py-2 rounded-lg bg-white text-indigo-700 text-sm font-medium hover:bg-indigo-50">
        + Plan New Trip
    </a>
</div>

<div class="grid gap-4 sm:grid-cols-3 mb-8">
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <p class="text-sm text-slate-500">Total Trips</p>
        <p class="text-2xl font-bold mt-2">{{ $totalTrips }}</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <p class="text-sm text-slate-500">Total Budget</p>
        <p class="text-2xl font-bold mt-2">RM {{ number_format($totalBudget, 2) }}</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <p class="text-sm text-slate-500">Total Spent</p>
        <p class="text-2xl font-bold mt-2">RM {{ number_format($totalSpent, 2) }}</p>
    </div>
</div>

<div class="flex items-center justify-between mb-6">
    <h2 class="text-xl font-bold">Your Trips</h2>
    <a href="{{ route('trips.index') }}" class="text-sm text-indigo-600 hover:text-indigo-700">
        View all trips
    </a>
</div>

@if (empty($trips))
<p class="text-slate-500">No trips found.</p>
@else
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($trips as $trip)
        @php
            $covers = ['beach', 'city', 'mountain', 'sunset'];
            $cover = in_array($trip['cover'] ?? '', $covers) ? $trip['cover'] : 'sunset';
            $status = $trip['status'] ?? 'Upcoming';

            if ($status === 'Active') {
                $statusClass = 'bg-green-50 text-green-700';
            } elseif ($status === 'Upcoming') {
                $statusClass = 'bg-blue-50 text-blue-700';
            } else {
                $statusClass = 'bg-slate-100 text-slate-600';
            }
        @endphp

        <a href="{{ route('trips.show', $trip['id']) }}"
           class="block bg-white rounded-xl border border-slate-200 overflow-hidden hover:border-indigo-300 hover:shadow-sm transition">
            <img src="{{ asset('covers/' . $cover . '.jpg') }}"
                 alt="{{ $trip['trip_name'] ?? '' }}"
                 class="h-32 w-full object-cover">

            <div class="p-5">
                <div class="flex items-start justify-between gap-3 mb-2">
                    <h3 class="text-lg font-semibold">
                        {{ $trip['trip_name'] ?? 'Untitled trip' }}
                    </h3>

                    <span class="text-xs px-2 py-1 rounded-full {{ $statusClass }}">
                        {{ $status }}
                    </span>
                </div>

                <p class="text-slate-500 text-sm mb-3">
                    {{ $trip['destination'] ?? '' }}
                </p>

                <div class="text-sm text-slate-600 space-y-1">
                    @if (!empty($trip['start_date']) && !empty($trip['end_date']))
                    <div class="text-slate-500">
                        {{ \Illuminate\Support\Carbon::parse($trip['start_date'])->format('d M Y') }}
                        -
                        {{ \Illuminate\Support\Carbon::parse($trip['end_date'])->format('d M Y') }}
                    </div>
                    @endif

                    <div>Budget: RM {{ number_format($trip['budget'] ?? 0, 2) }}</div>

                    @isset($trip['total_spent'])
                    <div>Spent: RM {{ number_format($trip['total_spent'], 2) }}</div>
                    @endisset
                </div>
            </div>
        </a>
    @endforeach
</div>
@endif
@endsection