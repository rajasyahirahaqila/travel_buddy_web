@extends('layouts.app')

@section('content')
@php $editing = !is_null($activity); @endphp

<a href="{{ route('itinerary.index', $trip['id']) }}" class="text-indigo-600 text-sm">&larr; Back to itinerary</a>
<h1 class="text-2xl font-bold mt-4 mb-6">{{ $editing ? 'Edit activity' : 'Add activity' }}</h1>

<form method="POST" class="max-w-lg space-y-4"
    action="{{ $editing
              ? route('itinerary.update', [$trip['id'], $activity['id']])
              : route('itinerary.store', $trip['id']) }}">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div>
        <label class="block text-sm font-medium mb-1">Activity</label>
        <input type="text" name="activity" required
            value="{{ old('activity', $activity['activity'] ?? '') }}"
            class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-indigo-400">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Date</label>
        <input type="date" name="activity_date" required
            min="{{ $trip['start_date'] ?? '' }}"
            max="{{ $trip['end_date'] ?? '' }}"
            value="{{ old('activity_date', $activity['activity_date'] ?? '') }}"
            class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-indigo-400">
    </div>

    <div class="flex gap-4">
        <div class="flex-1">
            <label class="block text-sm font-medium mb-1">Start time</label>
            <input type="time" name="start_time"
                value="{{ old('start_time', $activity['start_time'] ?? '') }}"
                class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-indigo-400">
        </div>
        <div class="flex-1">
            <label class="block text-sm font-medium mb-1">End time</label>
            <input type="time" name="end_time"
                value="{{ old('end_time', $activity['end_time'] ?? '') }}"
                class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-indigo-400">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Category</label>
        <select name="category"
            class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-indigo-400">
            @foreach ($categories as $cat)
            <option value="{{ $cat }}"
                {{ old('category', $activity['category'] ?? 'Activities') === $cat ? 'selected' : '' }}>
                {{ $cat }}
            </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Location</label>
        <input type="text" name="location"
            value="{{ old('location', $activity['location'] ?? '') }}"
            class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-indigo-400">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Notes</label>
        <textarea name="notes" rows="3"
            class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-indigo-400">{{ old('notes', $activity['notes'] ?? '') }}</textarea>
    </div>

    @if ($errors->any())
    <div class="bg-red-50 text-red-700 px-4 py-3 rounded-lg text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $err)
            <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <button type="submit" class="px-5 py-2 rounded-lg bg-indigo-600 text-white text-sm hover:bg-indigo-700">
        {{ $editing ? 'Save changes' : 'Add activity' }}
    </button>
</form>
@endsection