@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">Alerts</h1>
    <p class="text-slate-500 mt-1">Stay updated about invitations, budgets, and upcoming trips.</p>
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

@php
    $hasAlerts = !empty($invitations) || !empty($budgetWarnings) || !empty($upcomingTrips);
@endphp

@if (!$hasAlerts)
<div class="bg-white border border-slate-200 rounded-xl p-10 text-center">
    <div class="text-4xl mb-3">🔔</div>
    <h2 class="text-lg font-bold">No alerts right now</h2>
    <p class="text-slate-500 mt-1">You are all caught up.</p>
</div>
@endif

@if (!empty($invitations))
<div class="mb-8">
    <h2 class="text-xl font-bold mb-4">Trip Invitations</h2>

    <div class="space-y-4">
        @foreach ($invitations as $invite)
        <div class="bg-white border border-indigo-100 rounded-xl p-5">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="font-semibold text-slate-900">
                        {{ $invite['trip_name'] ?? 'Unknown trip' }}
                    </p>

                    <p class="text-sm text-slate-500 mt-1">
                        {{ $invite['inviter_name'] ?? 'Someone' }} invited you to join this trip.
                    </p>
                </div>

                <div class="flex gap-2">
                    <form method="POST" action="{{ route('alerts.invitations.respond') }}">
                        @csrf
                        <input type="hidden" name="invitation_id" value="{{ $invite['id'] }}">
                        <input type="hidden" name="action" value="accept">

                        <button
                            type="submit"
                            class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700"
                        >
                            Accept
                        </button>
                    </form>

                    <form method="POST" action="{{ route('alerts.invitations.respond') }}">
                        @csrf
                        <input type="hidden" name="invitation_id" value="{{ $invite['id'] }}">
                        <input type="hidden" name="action" value="decline">

                        <button
                            type="submit"
                            class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50"
                        >
                            Decline
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

@if (!empty($budgetWarnings))
<div class="mb-8">
    <h2 class="text-xl font-bold mb-4">Budget Warnings</h2>

    <div class="space-y-4">
        @foreach ($budgetWarnings as $trip)
            @php
                $budget = (float) ($trip['budget'] ?? 0);
                $spent = (float) ($trip['total_spent'] ?? 0);
                $percent = $budget > 0 ? round(($spent / $budget) * 100) : 0;
            @endphp

            <div class="bg-white border border-amber-100 rounded-xl p-5">
                <div class="flex items-start gap-4">
                    <div class="h-11 w-11 rounded-xl bg-amber-50 flex items-center justify-center text-xl">
                        ⚠️
                    </div>

                    <div class="flex-1">
                        <p class="font-semibold text-slate-900">
                            {{ $trip['trip_name'] ?? 'Untitled trip' }}
                        </p>

                        <p class="text-sm text-slate-500 mt-1">
                            {{ $percent }}% of budget used
                            (RM {{ number_format($spent, 2) }} / RM {{ number_format($budget, 2) }})
                        </p>

                        <div class="w-full bg-slate-100 rounded-full h-2 mt-3">
                            <div
                                class="bg-amber-400 h-2 rounded-full"
                                style="width: {{ min($percent, 100) }}%"
                            ></div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

@if (!empty($upcomingTrips))
<div class="mb-8">
    <h2 class="text-xl font-bold mb-4">Upcoming Trips</h2>

    <div class="space-y-4">
        @foreach ($upcomingTrips as $trip)
            @php
                $start = \Illuminate\Support\Carbon::parse($trip['start_date'])->startOfDay();
                $daysUntil = \Illuminate\Support\Carbon::today()->diffInDays($start, false);

                if ($daysUntil === 0) {
                    $label = 'Starts today!';
                } elseif ($daysUntil === 1) {
                    $label = 'Starts tomorrow';
                } else {
                    $label = 'Starts in ' . $daysUntil . ' days';
                }
            @endphp

            <div class="bg-white border border-indigo-100 rounded-xl p-5">
                <div class="flex items-start gap-4">
                    <div class="h-11 w-11 rounded-xl bg-indigo-50 flex items-center justify-center text-xl">
                        📅
                    </div>

                    <div>
                        <p class="font-semibold text-slate-900">
                            {{ $trip['trip_name'] ?? 'Untitled trip' }}
                        </p>

                        <p class="text-sm text-slate-500 mt-1">
                            {{ $label }} · {{ $start->format('d M Y') }}
                        </p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif
@endsection