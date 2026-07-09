@extends('layouts.app')

@section('content')

@php
    $total = collect($expenses)->sum('amount');
    $tripCount = collect($expenses)
        ->pluck('trip_name')
        ->unique()
        ->count();
@endphp

<div class="flex flex-col gap-6">

    {{-- HEADER --}}
    <div
        class="flex flex-col gap-4 sm:flex-row
               sm:items-center sm:justify-between"
    >
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Expenses
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Track and manage your trip spending
            </p>
        </div>

        <a
            href="{{ route('expenses.create') }}"
            class="inline-flex items-center justify-center gap-2
                   rounded-xl bg-indigo-600 px-5 py-3 font-medium
                   text-white transition hover:bg-indigo-700"
        >
            <span class="text-xl">+</span>
            Add Expense
        </a>
    </div>


    {{-- MESSAGES --}}
    @if (session('success'))
        <div
            class="rounded-xl border border-emerald-200
                   bg-emerald-50 px-4 py-3 text-emerald-700"
        >
            {{ session('success') }}
        </div>
    @endif

    @if ($error)
        <div
            class="rounded-xl border border-red-200
                   bg-red-50 px-4 py-3 text-red-700"
        >
            {{ $error }}
        </div>
    @endif


    {{-- TRIP FILTER --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5">

        <form
            method="GET"
            action="{{ route('wallet') }}"
            class="flex flex-col gap-3 sm:flex-row sm:items-end"
        >
            <div class="flex-1">
                <label
                    for="trip_id"
                    class="mb-2 block text-sm font-medium text-slate-700"
                >
                    Filter by Trip
                </label>

                <select
                    id="trip_id"
                    name="trip_id"
                    class="w-full rounded-xl border border-slate-300
                           px-4 py-3 focus:border-indigo-500
                           focus:ring-indigo-500"
                >
                    <option value="">
                        All Trips
                    </option>

                    @foreach ($trips as $trip)
                        <option
                            value="{{ $trip['id'] }}"
                            @selected(
                                (string) $tripId ===
                                (string) $trip['id']
                            )
                        >
                            {{ $trip['trip_name'] }}
                            — {{ $trip['destination'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button
                type="submit"
                class="rounded-xl bg-indigo-600 px-6 py-3
                       font-medium text-white transition
                       hover:bg-indigo-700"
            >
                Filter
            </button>

            @if ($tripId)
                <a
                    href="{{ route('wallet') }}"
                    class="rounded-xl border border-slate-300 px-6 py-3
                           text-center font-medium text-slate-700
                           transition hover:bg-slate-50"
                >
                    Clear
                </a>
            @endif
        </form>

    </div>


    {{-- SUMMARY --}}
    <div class="grid gap-4 md:grid-cols-3">

        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">
                        Total Expenses
                    </p>

                    <p class="mt-2 text-2xl font-bold text-slate-900">
                        RM {{ number_format($total, 2) }}
                    </p>
                </div>

                <div
                    class="flex h-12 w-12 items-center justify-center
                           rounded-xl bg-indigo-50 font-semibold
                           text-indigo-600"
                >
                    RM
                </div>
            </div>
        </div>


        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">
                        Expenses Recorded
                    </p>

                    <p class="mt-2 text-2xl font-bold text-slate-900">
                        {{ count($expenses) }}
                    </p>
                </div>

                <div
                    class="flex h-12 w-12 items-center justify-center
                           rounded-xl bg-blue-50 text-xl text-blue-600"
                >
                    #
                </div>
            </div>
        </div>


        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">
                        Trips
                    </p>

                    <p class="mt-2 text-2xl font-bold text-slate-900">
                        {{ $tripCount }}
                    </p>
                </div>

                <div
                    class="flex h-12 w-12 items-center justify-center
                           rounded-xl bg-emerald-50 text-xl
                           text-emerald-600"
                >
                    ✈
                </div>
            </div>
        </div>

    </div>


    {{-- EXPENSE HISTORY --}}
    <div
        class="overflow-hidden rounded-2xl border
               border-slate-200 bg-white"
    >

        <div class="border-b border-slate-200 px-6 py-5">
            <h2 class="text-lg font-semibold text-slate-900">
                Expense History
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                @if ($tripId)
                    Expenses for the selected trip
                @else
                    All expenses from your trips
                @endif
            </p>
        </div>


        @if (empty($expenses))

            {{-- EMPTY STATE --}}
            <div class="py-16 text-center">
                <p class="text-slate-500">
                    No expenses found.
                </p>

                @if ($tripId)
                    <a
                        href="{{ route('wallet') }}"
                        class="mt-4 inline-flex rounded-xl
                               border border-slate-300 px-5 py-3
                               font-medium text-slate-700
                               hover:bg-slate-50"
                    >
                        View All Trips
                    </a>
                @else
                    <a
                        href="{{ route('expenses.create') }}"
                        class="mt-4 inline-flex rounded-xl
                               bg-indigo-600 px-5 py-3
                               font-medium text-white
                               hover:bg-indigo-700"
                    >
                        Add Your First Expense
                    </a>
                @endif
            </div>

        @else

            {{-- DESKTOP TABLE --}}
            <div class="hidden overflow-x-auto md:block">

                <table class="w-full">
                    <thead class="bg-slate-50">
                        <tr
                            class="text-left text-xs font-semibold
                                   uppercase tracking-wider text-slate-500"
                        >
                            <th class="px-6 py-4">Expense</th>
                            <th class="px-6 py-4">Trip</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Paid By</th>
                            <th class="px-6 py-4">Split</th>

                            <th class="px-6 py-4 text-right">
                                Amount
                            </th>

                            <th class="px-6 py-4 text-right">
                                Action
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach ($expenses as $expense)

                            <tr class="transition hover:bg-slate-50">

                                <td class="px-6 py-4">
                                    <p class="font-medium text-slate-900">
                                        {{ $expense['title'] }}
                                    </p>

                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ $expense['country'] }}
                                    </p>
                                </td>


                                <td class="px-6 py-4 text-sm text-slate-600">
                                    {{ $expense['trip_name'] }}
                                </td>


                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex rounded-full
                                               bg-indigo-50 px-3 py-1
                                               text-xs font-medium
                                               text-indigo-700"
                                    >
                                        {{ $expense['category'] }}
                                    </span>
                                </td>


                                <td class="px-6 py-4 text-sm text-slate-600">
                                    {{ $expense['paid_by'] }}
                                </td>


                                <td class="px-6 py-4">
                                    <p class="text-sm text-slate-700">
                                        {{ $expense['split_method'] }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $expense['participants'] }}
                                        people
                                    </p>
                                </td>


                                <td class="px-6 py-4 text-right">
                                    <p class="font-semibold text-slate-900">
                                        RM
                                        {{ number_format(
                                            $expense['amount'],
                                            2
                                        ) }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        @if (
                                            $expense['split_method']
                                            === 'Equal'
                                        )
                                            RM
                                            {{ number_format(
                                                $expense['per_person'],
                                                2
                                            ) }}
                                            / person
                                        @else
                                            Custom split
                                        @endif
                                    </p>
                                </td>


                                <td class="px-6 py-4 text-right">
                                    <a
                                        href="{{ route(
                                            'expenses.show',
                                            $expense['id']
                                        ) }}"
                                        class="text-sm font-medium
                                               text-indigo-600
                                               hover:text-indigo-800"
                                    >
                                        View
                                    </a>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>
                </table>

            </div>


            {{-- MOBILE CARDS --}}
            <div class="divide-y divide-slate-100 md:hidden">

                @foreach ($expenses as $expense)

                    <div class="p-5">

                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="font-semibold text-slate-900">
                                    {{ $expense['title'] }}
                                </h3>

                                <p class="mt-1 text-sm text-slate-500">
                                    {{ $expense['trip_name'] }}
                                </p>
                            </div>

                            <p
                                class="whitespace-nowrap font-bold
                                       text-slate-900"
                            >
                                RM
                                {{ number_format(
                                    $expense['amount'],
                                    2
                                ) }}
                            </p>
                        </div>


                        <div class="mt-4 flex flex-wrap gap-2">
                            <span
                                class="rounded-full bg-indigo-50
                                       px-3 py-1 text-xs font-medium
                                       text-indigo-700"
                            >
                                {{ $expense['category'] }}
                            </span>

                            <span
                                class="rounded-full bg-slate-100
                                       px-3 py-1 text-xs font-medium
                                       text-slate-600"
                            >
                                {{ $expense['split_method'] }}
                            </span>
                        </div>


                        <div
                            class="mt-4 flex items-center justify-between
                                   border-t border-slate-100 pt-4"
                        >
                            <div>
                                <p class="text-sm text-slate-500">
                                    Paid by {{ $expense['paid_by'] }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $expense['participants'] }}
                                    people

                                    @if (
                                        $expense['split_method']
                                        === 'Equal'
                                    )
                                        · RM
                                        {{ number_format(
                                            $expense['per_person'],
                                            2
                                        ) }}
                                        / person
                                    @endif
                                </p>
                            </div>

                            <a
                                href="{{ route(
                                    'expenses.show',
                                    $expense['id']
                                ) }}"
                                class="text-sm font-medium
                                       text-indigo-600
                                       hover:text-indigo-800"
                            >
                                View
                            </a>
                        </div>

                    </div>

                @endforeach

            </div>

        @endif

    </div>

</div>

@endsection