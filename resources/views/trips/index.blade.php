@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Trips</h1>
    <a href="{{ route('trips.create') }}"
        class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm hover:bg-indigo-700">+ New trip</a>
</div>
@if (session('status'))
<div class="bg-green-50 text-green-700 px-4 py-3 rounded-lg mb-6">{{ session('status') }}</div>
@endif
@if ($error)
<div class="bg-red-50 text-red-700 px-4 py-3 rounded-lg mb-6">{{ $error }}</div>
@endif

@if (empty($trips))
<p class="text-slate-500">No trips found.</p>
@else
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($trips as $trip)
    @php
    $covers = ['beach', 'city', 'mountain', 'sunset'];
    $cover = in_array($trip['cover'] ?? '', $covers) ? $trip['cover'] : 'sunset';
    @endphp
    <a href="{{ route('trips.show', $trip['id']) }}"
        class="block bg-white rounded-xl border border-slate-200 overflow-hidden hover:border-indigo-300 hover:shadow-sm transition">
        <img src="{{ asset('covers/' . $cover . '.jpg') }}" alt="{{ $trip['trip_name'] ?? '' }}"
            class="h-32 w-full object-cover">
        <div class="p-5">
            <h2 class="text-lg font-semibold">{{ $trip['trip_name'] ?? 'Untitled trip' }}</h2>
            <p class="text-slate-500 text-sm mb-3">{{ $trip['destination'] ?? '' }}</p>
            <div class="text-sm text-slate-600 space-y-1">
                @if (!empty($trip['start_date']) && !empty($trip['end_date']))
                <div class="text-slate-500">
                    {{ \Illuminate\Support\Carbon::parse($trip['start_date'])->format('d M Y') }}
                    &ndash;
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