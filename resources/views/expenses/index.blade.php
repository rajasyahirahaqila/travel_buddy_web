@extends('layouts.app')

@section('content')

<div class="flex flex-col gap-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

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
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 font-medium text-white transition hover:bg-indigo-700"
        >
            <span class="text-xl leading-none">+</span>
            Add Expense
        </a>

    </div>


    {{-- Success Message --}}
    @if (session('success'))

        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-700">
            {{ session('success') }}
        </div>

    @endif

    {{-- Error Message --}}
    @if ($error)

        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-700">
            {{ $error }}
        </div>

    @endif


    {{-- Summary Cards --}}
    <div class="grid gap-4 md:grid-cols-3">

        {{-- Total Expenses --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-slate-500">
                        Total Expenses
                    </p>

                    <p class="mt-2 text-2xl font-bold text-slate-900">
                        RM {{ number_format(
                            collect($expenses)->sum(
                                fn ($expense) => (float) ($expense['amount'] ?? 0)
                            ),
                            2
                        ) }}
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-lg font-semibold text-indigo-600">
                    RM
                </div>

            </div>

        </div>


        {{-- Number of Expenses --}}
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

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-xl text-blue-600">
                    #
                </div>

            </div>

        </div>


        {{-- Number of Trips --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-slate-500">
                        Trips
                    </p>

                    <p class="mt-2 text-2xl font-bold text-slate-900">
                        {{ collect($expenses)->pluck('trip_name')->unique()->count() }}
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-xl text-emerald-600">
                    ✈
                </div>

            </div>

        </div>

    </div>


    {{-- Expense History --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">

        {{-- Expense History Header --}}
        <div class="border-b border-slate-200 px-6 py-5">

            <h2 class="text-lg font-semibold text-slate-900">
                Expense History
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                All expenses from your trips
            </p>

        </div>


        {{-- Empty Expenses --}}
        @if (empty($expenses))

            <div class="py-16 text-center">

                <p class="text-slate-500">
                    No expenses found.
                </p>

                <a
                    href="{{ route('expenses.create') }}"
                    class="mt-4 inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 font-medium text-white transition hover:bg-indigo-700"
                >
                    Add Your First Expense
                </a>

            </div>

        @else


            {{-- Desktop Expense Table --}}
            <div class="hidden overflow-x-auto md:block">

                <table class="w-full">

                    <thead class="bg-slate-50">

                        <tr class="text-left text-xs font-semibold uppercase tracking-wider text-slate-500">

                            <th class="px-6 py-4">
                                Expense
                            </th>

                            <th class="px-6 py-4">
                                Trip
                            </th>

                            <th class="px-6 py-4">
                                Category
                            </th>

                            <th class="px-6 py-4">
                                Paid By
                            </th>

                            <th class="px-6 py-4">
                                Split
                            </th>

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

                                {{-- Expense Name --}}
                                <td class="px-6 py-4">

                                    <div class="font-medium text-slate-900">
                                        {{ $expense['title'] ?? 'Unnamed Expense' }}
                                    </div>

                                    <div class="mt-1 text-sm text-slate-500">
                                        {{ $expense['country'] ?? '-' }}
                                    </div>

                                </td>


                                {{-- Trip --}}
                                <td class="px-6 py-4 text-sm text-slate-600">

                                    {{ $expense['trip_name'] ?? '-' }}

                                </td>


                                {{-- Category --}}
                                <td class="px-6 py-4">

                                    <span class="inline-flex rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700">

                                        {{ $expense['category'] ?? '-' }}

                                    </span>

                                </td>


                                {{-- Paid By --}}
                                <td class="px-6 py-4 text-sm text-slate-600">

                                    {{ $expense['paid_by'] ?? '-' }}

                                </td>


                                {{-- Split Method --}}
                                <td class="px-6 py-4">

                                    <div class="text-sm text-slate-700">

                                        {{ $expense['split_method'] ?? '-' }}

                                    </div>

                                    <div class="mt-1 text-xs text-slate-500">

                                        {{ $expense['participants'] ?? 0 }} people

                                    </div>

                                </td>


                                {{-- Amount --}}
                                <td class="px-6 py-4 text-right">

                                    <div class="font-semibold text-slate-900">

                                        RM {{ number_format(
                                            (float) ($expense['amount'] ?? 0),
                                            2
                                        ) }}

                                    </div>

                                    <div class="mt-1 text-xs text-slate-500">

                                        @if (($expense['split_method'] ?? '') === 'Equal')

                                            RM {{ number_format(
                                                (float) ($expense['per_person'] ?? 0),
                                                2
                                            ) }} / person

                                        @else

                                            Custom split

                                        @endif

                                    </div>

                                </td>


                                {{-- View Link --}}
                                <td class="px-6 py-4 text-right">

                                    <a
                                        href="{{ route('expenses.show', $expense['id']) }}"
                                        class="text-sm font-medium text-indigo-600 hover:text-indigo-800"
                                    >
                                        View
                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


            {{-- Mobile Expense Cards --}}
            <div class="divide-y divide-slate-100 md:hidden">

                @foreach ($expenses as $expense)

                    <div class="p-5">

                        <div class="flex items-start justify-between gap-4">

                            <div>

                                <h3 class="font-semibold text-slate-900">

                                    {{ $expense['title'] ?? 'Unnamed Expense' }}

                                </h3>

                                <p class="mt-1 text-sm text-slate-500">

                                    {{ $expense['trip_name'] ?? '-' }}

                                </p>

                            </div>


                            <p class="whitespace-nowrap font-bold text-slate-900">

                                RM {{ number_format(
                                    (float) ($expense['amount'] ?? 0),
                                    2
                                ) }}

                            </p>

                        </div>


                        <div class="mt-4 flex flex-wrap gap-2">

                            <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700">

                                {{ $expense['category'] ?? '-' }}

                            </span>

                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">

                                {{ $expense['split_method'] ?? '-' }}

                            </span>

                        </div>


                        <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-4">

                            <div>

                                <p class="text-sm text-slate-500">

                                    Paid by {{ $expense['paid_by'] ?? '-' }}

                                </p>

                                <p class="mt-1 text-xs text-slate-400">

                                    {{ $expense['participants'] ?? 0 }} people

                                    @if (($expense['split_method'] ?? '') === 'Equal')

                                        · RM {{ number_format(
                                            (float) ($expense['per_person'] ?? 0),
                                            2
                                        ) }} / person

                                    @endif

                                </p>

                            </div>


                            {{-- Mobile View Link --}}
                            <a
                                href="{{ route('expenses.show', $expense['id']) }}"
                                class="text-sm font-medium text-indigo-600 hover:text-indigo-800"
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