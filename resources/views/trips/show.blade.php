@extends('layouts.app')

@section('content')
<a href="{{ route('trips.index') }}" class="text-indigo-600 text-sm">&larr; Back to trips</a>

<div class="flex justify-end gap-3 mb-2">
    <a href="{{ route('trips.edit', $trip['id']) }}"
        class="px-4 py-2 rounded-lg border border-slate-300 text-sm hover:bg-slate-50">Edit trip</a>
    <button type="button"
        onclick="if (confirm('Delete this ENTIRE trip? This will also permanently delete all its expenses, members, and itinerary activities. This cannot be undone.')) document.getElementById('delete-trip').submit()"
        class="px-4 py-2 rounded-lg bg-red-600 text-white text-sm hover:bg-red-700">Delete trip</button>
    <form id="delete-trip" method="POST" action="{{ route('trips.destroy', $trip['id']) }}" class="hidden">
        @csrf @method('DELETE')
    </form>
</div>

@if ($error)
<div class="bg-red-50 text-red-700 px-4 py-3 rounded-lg mt-4">{{ $error }}</div>
@else
@php
$covers = ['beach', 'city', 'mountain', 'sunset'];
$cover = in_array($trip['cover'] ?? '', $covers) ? $trip['cover'] : 'sunset';
@endphp
<img src="{{ asset('covers/' . $cover . '.jpg') }}" alt="{{ $trip['trip_name'] ?? '' }}"
    class="w-full h-48 md:h-64 lg:h-80 object-cover rounded-xl mt-4 mb-5">

<h1 class="text-2xl font-bold mb-1">{{ $trip['trip_name'] ?? 'Untitled trip' }}</h1>
<p class="text-slate-500">{{ $trip['destination'] ?? '' }}</p>

@if (!empty($trip['start_date']) && !empty($trip['end_date']))
<p class="text-slate-500 text-sm mb-6">
    {{ \Illuminate\Support\Carbon::parse($trip['start_date'])->format('d M Y') }}
    &ndash;
    {{ \Illuminate\Support\Carbon::parse($trip['end_date'])->format('d M Y') }}
</p>
@else
<div class="mb-6"></div>
@endif

{{-- Members --}}
@if (!empty($trip['members']))
<div class="flex items-center gap-2 mb-6">
    <div class="flex -space-x-2">
        @foreach ($trip['members'] as $member)
        @php
        // Build initials from the name: "Maya Chen" -> "MC"
        $words = preg_split('/\s+/', trim($member['name'] ?? '?'));
        $initials = strtoupper(substr($words[0], 0, 1) . (count($words) > 1 ? substr(end($words), 0, 1) : ''));
        // Pick a stable color from the name so each person keeps the same shade.
        $colors = ['bg-indigo-500','bg-rose-500','bg-emerald-500','bg-amber-500','bg-sky-500','bg-violet-500'];
        $color = $colors[crc32($member['name'] ?? '') % count($colors)];
        @endphp
        <div class="w-9 h-9 rounded-full {{ $color }} text-white text-xs font-semibold
                            flex items-center justify-center ring-2 ring-white"
            title="{{ $member['name'] ?? '' }}">
            {{ $initials }}
        </div>
        @endforeach
    </div>
    <a href="{{ route('members.index', $trip['id']) }}" class="text-sm text-indigo-600 hover:text-indigo-800 ml-2">
        {{ count($trip['members']) }} member{{ count($trip['members']) === 1 ? '' : 's' }}
    </a>
</div>
@endif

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
    <a href="{{ route('members.index', $trip['id']) }}"
        class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm hover:bg-indigo-700">Members</a>
    {{-- <a href="{{ route('expenses.index', $trip['id']) }}"
    class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm hover:bg-indigo-700">View expenses</a> --}}
</div>
@endif
@endsection