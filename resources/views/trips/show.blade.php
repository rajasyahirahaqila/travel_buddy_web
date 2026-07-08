@extends('layouts.app')

@section('content')
<a href="{{ route('trips.index') }}" class="text-indigo-600 text-sm">&larr; Back to trips</a>

@if ($error)
<div class="bg-red-50 text-red-700 px-4 py-3 rounded-lg mt-4">{{ $error }}</div>
@else
<h1 class="text-2xl font-bold mt-4 mb-1">{{ $trip['trip_name'] ?? 'Untitled trip' }}</h1>
<p class="text-slate-500 mb-6">{{ $trip['destination'] ?? '' }}</p>

<div class="grid gap-4 sm:grid-cols-3 mb-8">
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="text-slate-500 text-sm">Budget</div>
        <div class="text-xl font-semibold">RM {{ number_format($trip['budget'] ?? 0, 2) }}</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="text-slate-500 text-sm">Spent</div>
        <div class="text-xl font-semibold">RM {{ number_format($trip['total_spent'] ?? 0, 2) }}</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="text-slate-500 text-sm">Remaining</div>
        <div class="text-xl font-semibold">RM {{ number_format($trip['remaining'] ?? 0, 2) }}</div>
    </div>
</div>

<div class="flex gap-3">
    <a href="{{ route('itinerary.index', $trip['id']) }}"
        class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm hover:bg-indigo-700">Itinerary</a>
    <span class="px-4 py-2 rounded-lg bg-slate-100 text-slate-400 text-sm">Members</span>
</div>
@endif
@endsection