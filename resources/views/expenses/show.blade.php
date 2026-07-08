@extends('layouts.app')

@section('content')

<div class="max-w-5xl mx-auto">

    {{-- Back Button --}}
    <div class="mb-6">
        <a
            href="{{ route('wallet') }}"
            class="text-sm font-medium text-indigo-600 hover:text-indigo-800"
        >
            ← Back to Expenses
        </a>
    </div>


    {{-- Success Message --}}
    @if (session('success'))

        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-700">
            {{ session('success') }}
        </div>

    @endif


    {{-- Session Error Message --}}
    @if (session('error'))

        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-700">
            {{ session('error') }}
        </div>

    @endif


    {{-- API Error --}}
    @if ($error)

        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-700">
            {{ $error }}
        </div>

    @elseif ($expense)


        {{-- Header --}}
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <p class="text-sm font-medium text-indigo-600">
                    Expense Details
                </p>

                <h1 class="mt-1 text-3xl font-bold text-slate-900">
                    {{ $expense['expense_name'] ?? 'Unnamed Expense' }}
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    View and manage this expense
                </p>

            </div>


            {{-- Action Buttons --}}
            <div class="flex flex-wrap items-center gap-3">

                {{-- Edit Button --}}
                <a
                    href="{{ route('expenses.edit', $expense['id']) }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 font-medium text-slate-700 transition hover:bg-slate-50"
                >
                    Edit Expense
                </a>


                {{-- Delete Form --}}
                <form
                    method="POST"
                    action="{{ route('expenses.destroy', $expense['id']) }}"
                    onsubmit="return confirm('Are you sure you want to delete this expense? This action cannot be undone.');"
                >

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-red-600 px-5 py-3 font-medium text-white transition hover:bg-red-700"
                    >
                        Delete Expense
                    </button>

                </form>

            </div>

        </div>


        {{-- Main Grid --}}
        <div class="grid gap-6 lg:grid-cols-3">


            {{-- Left Side --}}
            <div class="space-y-6 lg:col-span-2">


                {{-- Amount Card --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center">

                    <p class="text-sm font-medium text-slate-500">
                        Total Amount
                    </p>

                    <p class="mt-3 text-4xl font-bold text-slate-900">
                        RM {{ number_format((float) ($expense['amount'] ?? 0), 2) }}
                    </p>

                </div>


                {{-- Expense Information --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6">

                    <h2 class="mb-6 text-lg font-semibold text-slate-900">
                        Expense Information
                    </h2>


                    <div class="grid gap-6 sm:grid-cols-2">


                        {{-- Category --}}
                        <div>

                            <p class="text-sm text-slate-500">
                                Category
                            </p>

                            <p class="mt-1 font-semibold text-slate-900">
                                {{ $expense['category'] ?? '-' }}
                            </p>

                        </div>


                        {{-- Split Method --}}
                        <div>

                            <p class="text-sm text-slate-500">
                                Split Method
                            </p>

                            <p class="mt-1 font-semibold text-slate-900">
                                {{ $expense['split_type'] ?? '-' }}
                            </p>

                        </div>


                        {{-- Trip --}}
                        <div>

                            <p class="text-sm text-slate-500">
                                Trip
                            </p>

                            <p class="mt-1 font-semibold text-slate-900">
                                {{ $expense['trip']['trip_name'] ?? '-' }}
                            </p>

                        </div>


                        {{-- Destination --}}
                        <div>

                            <p class="text-sm text-slate-500">
                                Destination
                            </p>

                            <p class="mt-1 font-semibold text-slate-900">
                                {{ $expense['trip']['destination'] ?? '-' }}
                            </p>

                        </div>


                        {{-- Paid By --}}
                        <div>

                            <p class="text-sm text-slate-500">
                                Paid By
                            </p>

                            <p class="mt-1 font-semibold text-slate-900">
                                {{ $expense['payer']['name'] ?? '-' }}
                            </p>

                        </div>


                        {{-- Number of Members --}}
                        <div>

                            <p class="text-sm text-slate-500">
                                Members
                            </p>

                            <p class="mt-1 font-semibold text-slate-900">
                                {{ count($expense['splits'] ?? []) }}
                            </p>

                        </div>


                        {{-- Created Date --}}
                        <div>

                            <p class="text-sm text-slate-500">
                                Created
                            </p>

                            <p class="mt-1 font-semibold text-slate-900">

                                @if (!empty($expense['created_at']))

                                    {{ \Carbon\Carbon::parse($expense['created_at'])->format('d M Y, h:i A') }}

                                @else

                                    -

                                @endif

                            </p>

                        </div>


                        {{-- Updated Date --}}
                        <div>

                            <p class="text-sm text-slate-500">
                                Last Updated
                            </p>

                            <p class="mt-1 font-semibold text-slate-900">

                                @if (!empty($expense['updated_at']))

                                    {{ \Carbon\Carbon::parse($expense['updated_at'])->format('d M Y, h:i A') }}

                                @else

                                    -

                                @endif

                            </p>

                        </div>

                    </div>

                </div>


                {{-- Split Details --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6">

                    <div class="mb-6 flex items-center justify-between gap-4">

                        <div>

                            <h2 class="text-lg font-semibold text-slate-900">
                                Split Details
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                {{ count($expense['splits'] ?? []) }}
                                members included in this expense
                            </p>

                        </div>


                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">

                            {{ $expense['split_type'] ?? '-' }} Split

                        </span>

                    </div>


                    @if (empty($expense['splits']))

                        <div class="rounded-xl bg-slate-50 px-4 py-6 text-center">

                            <p class="text-sm text-slate-500">
                                No split details found.
                            </p>

                        </div>

                    @else

                        <div class="space-y-3">

                            @foreach ($expense['splits'] as $split)

                                <div class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-4">

                                    <div class="flex items-center gap-3">


                                        {{-- Member Initial --}}
                                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-50 font-semibold text-indigo-600">

                                            {{ strtoupper(
                                                substr(
                                                    $split['user']['name'] ?? '?',
                                                    0,
                                                    1
                                                )
                                            ) }}

                                        </div>


                                        {{-- Member Information --}}
                                        <div>

                                            <p class="font-medium text-slate-900">

                                                {{ $split['user']['name'] ?? 'Unknown Member' }}

                                            </p>


                                            @if (($expense['paid_by'] ?? null) == ($split['user_id'] ?? null))

                                                <p class="mt-1 text-xs font-medium text-emerald-600">
                                                    Paid this expense
                                                </p>

                                            @else

                                                <p class="mt-1 text-xs text-slate-500">
                                                    Trip member
                                                </p>

                                            @endif

                                        </div>

                                    </div>


                                    {{-- Amount Owed --}}
                                    <div class="text-right">

                                        <p class="font-semibold text-slate-900">

                                            RM {{ number_format(
                                                (float) ($split['amount_owed'] ?? 0),
                                                2
                                            ) }}

                                        </p>

                                        <p class="mt-1 text-xs text-slate-500">
                                            owes
                                        </p>

                                    </div>

                                </div>

                            @endforeach

                        </div>


                        {{-- Split Total --}}
                        <div class="mt-5 border-t border-slate-200 pt-5">

                            <div class="flex items-center justify-between">

                                <span class="font-medium text-slate-600">
                                    Total Split Amount
                                </span>

                                <span class="text-lg font-bold text-slate-900">

                                    RM {{ number_format(
                                        collect($expense['splits'])->sum(
                                            fn ($split) =>
                                                (float) ($split['amount_owed'] ?? 0)
                                        ),
                                        2
                                    ) }}

                                </span>

                            </div>

                        </div>

                    @endif

                </div>


                {{-- Notes --}}
                @if (!empty($expense['notes']))

                    <div class="rounded-2xl border border-slate-200 bg-white p-6">

                        <h2 class="mb-3 text-lg font-semibold text-slate-900">
                            Notes
                        </h2>

                        <p class="text-slate-600">
                            {{ $expense['notes'] }}
                        </p>

                    </div>

                @endif


            </div>


            {{-- Right Side --}}
            <div>

                <div class="sticky top-6 rounded-2xl border border-slate-200 bg-white p-6">

                    <h2 class="text-lg font-semibold text-slate-900">
                        Summary
                    </h2>


                    <div class="mt-6 space-y-5">


                        {{-- Expense --}}
                        <div class="flex items-center justify-between gap-4">

                            <span class="text-sm text-slate-500">
                                Expense
                            </span>

                            <span class="text-right font-medium text-slate-900">
                                {{ $expense['expense_name'] ?? '-' }}
                            </span>

                        </div>


                        {{-- Trip --}}
                        <div class="flex items-center justify-between gap-4">

                            <span class="text-sm text-slate-500">
                                Trip
                            </span>

                            <span class="text-right font-medium text-slate-900">
                                {{ $expense['trip']['trip_name'] ?? '-' }}
                            </span>

                        </div>


                        {{-- Category --}}
                        <div class="flex items-center justify-between gap-4">

                            <span class="text-sm text-slate-500">
                                Category
                            </span>

                            <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700">

                                {{ $expense['category'] ?? '-' }}

                            </span>

                        </div>


                        {{-- Paid By --}}
                        <div class="flex items-center justify-between gap-4">

                            <span class="text-sm text-slate-500">
                                Paid By
                            </span>

                            <span class="font-medium text-slate-900">
                                {{ $expense['payer']['name'] ?? '-' }}
                            </span>

                        </div>


                        {{-- Split --}}
                        <div class="flex items-center justify-between gap-4">

                            <span class="text-sm text-slate-500">
                                Split
                            </span>

                            <span class="font-medium text-slate-900">
                                {{ $expense['split_type'] ?? '-' }}
                            </span>

                        </div>


                        {{-- Members --}}
                        <div class="flex items-center justify-between gap-4">

                            <span class="text-sm text-slate-500">
                                Members
                            </span>

                            <span class="font-medium text-slate-900">
                                {{ count($expense['splits'] ?? []) }}
                            </span>

                        </div>

                    </div>


                    <div class="my-6 border-t border-slate-200"></div>


                    {{-- Total --}}
                    <div class="flex items-center justify-between">

                        <span class="font-semibold text-slate-700">
                            Total
                        </span>

                        <span class="text-xl font-bold text-slate-900">

                            RM {{ number_format(
                                (float) ($expense['amount'] ?? 0),
                                2
                            ) }}

                        </span>

                    </div>

                </div>

            </div>

        </div>

    @endif

</div>

@endsection