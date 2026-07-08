@extends('layouts.app')

@section('content')
@if ($error)
<div class="bg-red-50 text-red-700 px-4 py-3 rounded-lg">{{ $error }}</div>
@else
<a href="{{ route('trips.show', $trip['id']) }}" class="text-indigo-600 text-sm">&larr; Back to trip</a>
<h1 class="text-2xl font-bold mt-4 mb-6">Itinerary — {{ $trip['trip_name'] ?? '' }}</h1>

@if (session('status'))
<div class="bg-green-50 text-green-700 px-4 py-3 rounded-lg mb-6">{{ session('status') }}</div>
@endif
<div class="mb-6">
    <a href="{{ route('itinerary.create', $trip['id']) }}"
        class="inline-block px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm hover:bg-indigo-700">+ Add activity</a>
</div>

@if (empty($grouped))
<p class="text-slate-500">No activities planned yet.</p>
@else
@foreach ($grouped as $date => $activities)
<div class="mb-8">
    <h2 class="text-sm font-semibold text-slate-400 uppercase tracking-wide mb-3">
        {{ \Illuminate\Support\Carbon::parse($date)->format('l, d M Y') }}
    </h2>
    <div class="space-y-3">
        @foreach ($activities as $activity)
        <div class="bg-white rounded-xl border border-slate-200 p-4 flex gap-4">
            <div class="text-indigo-600 font-mono text-sm w-16 shrink-0">
                {{ \Illuminate\Support\Carbon::parse($activity['start_time'])->format('H:i') }}
            </div>
            <div class="flex-1">
                <div class="flex items-center gap-2">
                    <span class="font-semibold">{{ $activity['activity'] }}</span>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-600">
                        {{ $activity['category'] }}
                    </span>
                </div>
                @if (!empty($activity['location']))
                <div class="text-slate-500 text-sm">{{ $activity['location'] }}</div>
                @endif
                @if (!empty($activity['notes']))
                <div class="text-slate-400 text-sm mt-1">{{ $activity['notes'] }}</div>
                @endif
            </div>
            <div class="flex gap-3 items-start shrink-0">
                <a href="{{ route('itinerary.edit', [$trip['id'], $activity['id']]) }}"
                    class="text-indigo-600 text-sm hover:text-indigo-800">Edit</a>
                <button type="button"
                    onclick="if (confirm('Delete this activity? This cannot be undone.')) document.getElementById('del-{{ $activity['id'] }}').submit()"
                    class="text-red-500 text-sm hover:text-red-700">Delete</button>
                <form id="del-{{ $activity['id'] }}" method="POST" class="hidden"
                    action="{{ route('itinerary.destroy', [$trip['id'], $activity['id']]) }}">
                    @csrf @method('DELETE')
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endforeach
@endif
@endif
@endsection