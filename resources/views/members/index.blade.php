@extends('layouts.app')

@section('content')
    @if ($error)
        <div class="bg-red-50 text-red-700 px-4 py-3 rounded-lg">{{ $error }}</div>
    @else
        <a href="{{ route('trips.show', $trip['id']) }}" class="text-indigo-600 text-sm">&larr; Back to trip</a>
        <h1 class="text-2xl font-bold mt-4 mb-6">Members — {{ $trip['trip_name'] ?? '' }}</h1>

        {{-- Flash messages --}}
        @if (session('status'))
            <div class="bg-green-50 text-green-700 px-4 py-3 rounded-lg mb-6">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="bg-red-50 text-red-700 px-4 py-3 rounded-lg mb-6">{{ session('error') }}</div>
        @endif

        {{-- Members list --}}
        <div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100 mb-8">
            @foreach ($members as $member)
                <div class="flex items-center justify-between p-4">
                    <div>
                        <div class="font-medium flex items-center gap-2">
                            {{ $member['name'] }}
                            @if (($member['role'] ?? '') === 'Owner')
                                <span class="text-xs px-2 py-0.5 rounded-full bg-amber-50 text-amber-600">Owner</span>
                            @endif
                        </div>
                        <div class="text-slate-500 text-sm">{{ $member['email'] }}</div>
                    </div>
                    @if (($member['role'] ?? '') !== 'Owner')
                        <button type="button"
                                onclick="document.getElementById('remove-{{ $member['id'] }}').submit()"
                                class="text-red-500 text-sm hover:text-red-700">Remove</button>
                        <form id="remove-{{ $member['id'] }}" method="POST"
                              action="{{ route('members.remove', [$trip['id'], $member['id']]) }}" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- Pending invitations --}}
        <h2 class="text-sm font-semibold text-slate-400 uppercase tracking-wide mb-3">Pending invitations</h2>
        @if (empty($invitations))
            <p class="text-slate-500 text-sm mb-8">No pending invitations.</p>
        @else
            <div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100 mb-8">
                @foreach ($invitations as $inv)
                    <div class="flex items-center justify-between p-4">
                        <div class="text-slate-600">{{ $inv['invitee_email'] }}</div>
                        <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 capitalize">
                            {{ $inv['status'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Invite form --}}
        <h2 class="text-sm font-semibold text-slate-400 uppercase tracking-wide mb-3">Invite someone</h2>
        <form method="POST" action="{{ route('members.invite', $trip['id']) }}" class="flex gap-3 max-w-md">
            @csrf
            <input type="email" name="invitee_email" placeholder="email@example.com" required
                   class="flex-1 px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-indigo-400">
            <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm hover:bg-indigo-700">
                Send invite
            </button>
        </form>
        @error('invitee_email')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror
    @endif
@endsection