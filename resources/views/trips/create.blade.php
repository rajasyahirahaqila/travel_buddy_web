@extends('layouts.app')

@section('content')
@php $editing = isset($trip) && !is_null($trip); @endphp<a href="{{ $editing ? route('trips.show', $trip['id']) : route('trips.index') }}" class="text-indigo-600 text-sm">&larr; Back</a>
<h1 class="text-2xl font-bold mt-4 mb-6">{{ $editing ? 'Edit trip' : 'New trip' }}</h1>

<form method="POST" class="max-w-lg space-y-4"
    action="{{ $editing ? route('trips.update', $trip['id']) : route('trips.store') }}">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div>
        <label class="block text-sm font-medium mb-1">Trip name</label>
        <input type="text" name="trip_name" required value="{{ old('trip_name', $trip['trip_name'] ?? '') }}"
            class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-indigo-400">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Destination</label>
        <input type="text" name="destination" required value="{{ old('destination', $trip['destination'] ?? '')}}"
            class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-indigo-400">
    </div>

    <div class="flex gap-4">
        <div class="flex-1">
            <label class="block text-sm font-medium mb-1">Start date</label>
            <input type="date" name="start_date" required value="{{ old('start_date', $trip['start_date'] ?? '')}}"
                class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-indigo-400">
        </div>
        <div class="flex-1">
            <label class="block text-sm font-medium mb-1">End date</label>
            <input type="date" name="end_date" required value="{{ old('end_date', $trip['start_date'] ?? '')}}"
                class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-indigo-400">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Budget (RM)</label>
        <input type="number" step="0.01" name="budget" required value="{{ old('budget', $trip['budget'] ?? 0) }}"
            class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-indigo-400">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Description</label>
        <textarea name="description" rows="2"
            class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-indigo-400">{{ old('description', $trip['description'] ?? '') }}</textarea>
    </div>

    {{-- Cover picker --}}
    <div>
        <label class="block text-sm font-medium mb-2">Cover photo</label>
        <div class="grid grid-cols-4 gap-3">
            @foreach ($covers as $i => $cover)
            <label class="cursor-pointer">
                <input type="radio" name="cover" value="{{ $cover }}" class="peer sr-only"
                    {{ old('cover', $trip['cover'] ?? 'sunset') === $cover ? 'checked' : '' }}>
                <img src="{{ asset('covers/' . $cover . '.jpg') }}" alt="{{ $cover }}"
                    class="h-20 w-full object-cover rounded-lg border-2 border-transparent
                                    peer-checked:border-indigo-500">
                <span class="block text-center text-xs mt-1 capitalize text-slate-500">{{ $cover }}</span>
            </label>
            @endforeach
        </div>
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
        {{ $editing ? 'Save changes' : 'Create trip' }}
    </button>
</form>
@endsection