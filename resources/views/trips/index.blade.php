@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Trips</h1>

@if ($error)
<div class="bg-red-50 text-red-700 px-4 py-3 rounded-lg mb-6">{{ $error }}</div>
@endif

@if (empty($trips))
<p class="text-slate-500">No trips found.</p>
@else
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($trips as $trip)
    <a href="{{ route('trips.show', $trip['id']) }}"
        class="block bg-white rounded-xl border border-slate-200 p-5 hover:border-indigo-300 hover:shadow-sm transition">
        <h2 class="text-lg font-semibold">{{ $trip['trip_name'] ?? 'Untitled trip' }}</h2>
        <p class="text-slate-500 text-sm mb-3">{{ $trip['destination'] ?? '' }}</p>
        <div class="text-sm text-slate-600 space-y-1">
            <div>Budget: RM {{ number_format($trip['budget'] ?? 0, 2) }}</div>
            @isset($trip['member_count'])
            <div>Members: {{ $trip['member_count'] }}</div>
            @endisset
            @isset($trip['total_spent'])
            <div>Spent: RM {{ number_format($trip['total_spent'], 2) }}</div>
            @endisset
        </div>
    </a>
    @endforeach
</div>
@endif
@endsection