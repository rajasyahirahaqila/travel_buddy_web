@extends('layouts.app')

@section('content')

<div class="mx-auto max-w-5xl">

    {{-- Header --}}
    <div class="mb-8">
        <a href="{{ route('expenses.show', $expense['id']) }}"
           class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
            ← Back to Expense
        </a>

        <h1 class="mt-3 text-3xl font-bold text-slate-900">
            Edit Expense
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Update your expense information
        </p>
    </div>

    @if ($error)
        <div class="mb-6 rounded-xl border border-red-200
                    bg-red-50 px-4 py-3 text-red-700">
            {{ $error }}
        </div>

    @elseif ($expense)

        <form id="expenseForm" method="POST"
              action="{{ route('expenses.update', $expense['id']) }}">
            @csrf
            @method('PUT')

            <div class="grid gap-6 lg:grid-cols-3">

                {{-- Main Content --}}
                <div class="space-y-6 lg:col-span-2">

                    {{-- Expense Information --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-6">
                        <h2 class="mb-6 text-lg font-semibold text-slate-900">
                            Expense Information
                        </h2>

                        <div class="mb-6">
                            <label for="amount"
                                   class="mb-2 block text-sm font-medium text-slate-700">
                                Amount
                            </label>

                            <div class="flex items-center rounded-xl border
                                        border-slate-300 focus-within:border-indigo-500">
                                <span class="px-4 text-lg font-semibold text-slate-500">
                                    RM
                                </span>

                                <input id="amount" name="amount" type="number"
                                       min="0" step="0.01"
                                       value="{{ $expense['amount'] }}"
                                       class="w-full border-0 bg-transparent px-0 py-4
                                              text-2xl font-bold focus:ring-0"
                                       required>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label for="title"
                                   class="mb-2 block text-sm font-medium text-slate-700">
                                What was it for?
                            </label>

                            <input id="title" name="title" type="text"
                                   value="{{ $expense['expense_name'] }}"
                                   class="w-full rounded-xl border border-slate-300
                                          px-4 py-3 focus:border-indigo-500
                                          focus:ring-indigo-500"
                                   required>
                        </div>

                        <div class="mb-6">
                            <label for="trip_id"
                                   class="mb-2 block text-sm font-medium text-slate-700">
                                Trip
                            </label>

                            <select id="trip_id"
                                    class="w-full rounded-xl border border-slate-300
                                           px-4 py-3 focus:border-indigo-500
                                           focus:ring-indigo-500"
                                    required>
                                @foreach ($trips as $trip)
                                    <option
                                        value="{{ $trip['id'] }}"
                                        data-destination="{{ $trip['destination'] ?? '' }}"
                                        @selected($trip['id'] == $expense['trip_id'])>
                                        {{ $trip['trip_name'] ?? 'Untitled Trip' }}
                                    </option>
                                @endforeach
                            </select>

                            <input id="country" name="country" type="hidden"
                                   value="{{ $expense['trip']['destination'] ?? '' }}">

                            <p id="destinationText"
                               class="mt-2 text-sm text-slate-500">
                                Destination:
                                {{ $expense['trip']['destination'] ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <label class="mb-3 block text-sm font-medium text-slate-700">
                                Category
                            </label>

                            <div class="grid grid-cols-2 gap-3 sm:grid-cols-5">
                                @foreach (
                                    ['Lodging', 'Food', 'Transport',
                                     'Activities', 'Shopping'] as $category
                                )
                                    <button
                                        type="button"
                                        data-category="{{ $category }}"
                                        class="category-button rounded-xl border
                                               px-3 py-4 text-sm font-medium transition">
                                        {{ $category }}
                                    </button>
                                @endforeach
                            </div>

                            <input id="category" name="category" type="hidden"
                                   value="{{ $expense['category'] }}">
                        </div>
                    </div>

                    {{-- Paid By --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-6">
                        <h2 class="mb-2 text-lg font-semibold text-slate-900">
                            Paid by
                        </h2>

                        <p class="mb-5 text-sm text-slate-500">
                            Select the member who paid for this expense
                        </p>

                        <div id="payersContainer" class="flex flex-wrap gap-3">
                            <p class="text-sm text-slate-500">
                                Loading members...
                            </p>
                        </div>

                        <input id="paid_by" name="paid_by" type="hidden"
                               value="{{ $expense['payer']['name'] ?? '' }}">
                    </div>

                    {{-- Split Method --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-6">
                        <h2 class="mb-5 text-lg font-semibold text-slate-900">
                            Split method
                        </h2>

                        <div class="mb-6 grid grid-cols-2
                                    rounded-xl bg-slate-100 p-1">
                            <button id="equalButton" type="button"
                                    class="rounded-lg px-4 py-3">
                                Equal
                            </button>

                            <button id="customButton" type="button"
                                    class="rounded-lg px-4 py-3">
                                Custom
                            </button>
                        </div>

                        <input id="split_method" name="split_method"
                               type="hidden"
                               value="{{ $expense['split_type'] }}">

                        <div id="splitContainer"></div>
                    </div>

                </div>

                {{-- Summary --}}
                <div>
                    <div class="sticky top-6 rounded-2xl border
                                border-slate-200 bg-white p-6">
                        <h2 class="text-lg font-semibold text-slate-900">
                            Expense Summary
                        </h2>

                        <div class="mt-6 space-y-4">
                            <div class="flex justify-between gap-4">
                                <span class="text-sm text-slate-500">
                                    Expense Amount
                                </span>

                                <span id="summaryAmount"
                                      class="font-semibold text-slate-900">
                                    RM {{ number_format((float) $expense['amount'], 2) }}
                                </span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-sm text-slate-500">
                                    Members
                                </span>

                                <span id="summaryMembers"
                                      class="font-semibold text-slate-900">
                                    {{ count($expense['splits'] ?? []) }}
                                </span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-sm text-slate-500">
                                    Split Method
                                </span>

                                <span id="summarySplit"
                                      class="font-semibold text-slate-900">
                                    {{ $expense['split_type'] }}
                                </span>
                            </div>
                        </div>

                        <div class="my-6 border-t border-slate-200"></div>

                        <button id="saveButton" type="submit"
                                class="w-full rounded-xl bg-emerald-500 px-5 py-4
                                       font-semibold text-white transition
                                       hover:bg-emerald-600">
                            Save Changes
                        </button>

                        <a href="{{ route('expenses.show', $expense['id']) }}"
                           class="mt-3 block w-full rounded-xl border
                                  border-slate-300 px-5 py-3 text-center
                                  font-medium text-slate-700 hover:bg-slate-50">
                            Cancel
                        </a>
                    </div>
                </div>

            </div>
        </form>

    @endif

</div>

@if ($expense)

<script>
const expense = @json($expense);
const $ = id => document.getElementById(id);

const form = $('expenseForm');
const tripSelect = $('trip_id');
const amountInput = $('amount');
const countryInput = $('country');
const destinationText = $('destinationText');
const payersContainer = $('payersContainer');
const paidByInput = $('paid_by');
const categoryInput = $('category');
const equalButton = $('equalButton');
const customButton = $('customButton');
const splitMethodInput = $('split_method');
const splitContainer = $('splitContainer');
const summaryAmount = $('summaryAmount');
const summaryMembers = $('summaryMembers');
const summarySplit = $('summarySplit');
const categoryButtons =
    document.querySelectorAll('.category-button');

let members = [];
let selectedPayerId = expense.paid_by;
let splitMethod = expense.split_type;
let existingSplits = expense.splits || [];


/* Category */

function selectCategory(category) {
    categoryInput.value = category;

    categoryButtons.forEach(button => {
        const selected = button.dataset.category === category;

        button.className = selected
            ? 'category-button rounded-xl border border-orange-400 ' +
              'bg-orange-50 px-3 py-4 text-sm font-medium ' +
              'text-orange-600 transition'
            : 'category-button rounded-xl border border-slate-200 ' +
              'bg-white px-3 py-4 text-sm font-medium text-slate-600 ' +
              'transition hover:border-indigo-300';
    });
}

categoryButtons.forEach(button => {
    button.addEventListener('click', () => {
        selectCategory(button.dataset.category);
    });
});


/* Members */

async function loadMembers() {
    payersContainer.innerHTML =
        '<p class="text-sm text-slate-500">Loading members...</p>';

    try {
        const response = await fetch(
            `http://127.0.0.1:8000/api/trips/${tripSelect.value}/members`
        );

        if (!response.ok) {
            throw new Error();
        }

        members = await response.json();

        if (!members.length) {
            payersContainer.innerHTML =
                '<p class="text-sm text-red-500">No members found.</p>';
            return;
        }

        const payerExists = members.some(
            member => member.id == selectedPayerId
        );

        if (!payerExists) {
            selectedPayerId = members[0].id;
        }

        renderPayers();
        renderSplit();
        updateSummary();

    } catch (error) {
        payersContainer.innerHTML =
            '<p class="text-sm text-red-500">' +
            'Could not load members.</p>';
    }
}


/* Payers */

function renderPayers() {
    payersContainer.innerHTML = '';

    members.forEach(member => {
        const button = document.createElement('button');
        const selected = member.id == selectedPayerId;

        button.type = 'button';
        button.textContent = member.name;

        button.className = selected
            ? 'rounded-full bg-slate-900 px-5 py-2 ' +
              'text-sm font-medium text-white'
            : 'rounded-full bg-slate-100 px-5 py-2 text-sm ' +
              'font-medium text-slate-700 hover:bg-slate-200';

        if (selected) {
            paidByInput.value = member.name;
        }

        button.addEventListener('click', () => {
            selectedPayerId = member.id;
            paidByInput.value = member.name;
            renderPayers();
        });

        payersContainer.appendChild(button);
    });
}


/* Trip */

tripSelect.addEventListener('change', () => {
    const option = tripSelect.options[tripSelect.selectedIndex];
    const destination = option.dataset.destination;

    countryInput.value = destination;
    destinationText.textContent = `Destination: ${destination}`;

    selectedPayerId = null;
    existingSplits = [];

    loadMembers();
});


/* Split Method */

function setSplitMethod(method) {
    splitMethod = method;
    splitMethodInput.value = method;

    updateSplitButtons();
    renderSplit();
    updateSummary();
}

equalButton.addEventListener('click', () => {
    setSplitMethod('Equal');
});

customButton.addEventListener('click', () => {
    setSplitMethod('Custom');
});

function updateSplitButtons() {
    const active =
        'rounded-lg bg-white px-4 py-3 ' +
        'font-semibold text-slate-900 shadow-sm';

    const inactive =
        'rounded-lg px-4 py-3 font-medium text-slate-500';

    equalButton.className =
        splitMethod === 'Equal' ? active : inactive;

    customButton.className =
        splitMethod === 'Custom' ? active : inactive;
}


/* Split Display */

function renderSplit() {
    if (!members.length) {
        splitContainer.innerHTML =
            '<p class="text-sm text-slate-500">No members found.</p>';
        return;
    }

    const amount = parseFloat(amountInput.value) || 0;

    if (splitMethod === 'Equal') {
        renderEqualSplit(amount);
    } else {
        renderCustomSplit(amount);
    }
}

function renderEqualSplit(amount) {
    const perPerson = amount / members.length;
    splitContainer.innerHTML = '';

    members.forEach(member => {
        splitContainer.insertAdjacentHTML(
            'beforeend',
            `<div class="mb-3 flex items-center justify-between
                         rounded-xl bg-slate-50 px-4 py-3">
                <span class="font-medium text-slate-700">
                    ${member.name}
                </span>

                <span class="font-semibold text-slate-900">
                    RM ${perPerson.toFixed(2)}
                </span>
            </div>`
        );
    });
}

function renderCustomSplit(amount) {
    splitContainer.innerHTML = '';

    members.forEach(member => {
        const oldSplit = existingSplits.find(
            split => split.user_id == member.id
        );

        const oldAmount = oldSplit
            ? parseFloat(oldSplit.amount_owed).toFixed(2)
            : '0.00';

        splitContainer.insertAdjacentHTML(
            'beforeend',
            `<div class="mb-3 flex items-center gap-4
                         rounded-xl bg-slate-50 px-4 py-3">
                <span class="flex-1 font-medium text-slate-700">
                    ${member.name}
                </span>

                <div class="flex items-center">
                    <span class="mr-2 text-sm text-slate-500">RM</span>

                    <input
                        type="number"
                        min="0"
                        step="0.01"
                        name="splits[${member.id}][amount]"
                        data-member-id="${member.id}"
                        value="${oldAmount}"
                        class="custom-split-input w-28 rounded-lg border
                               border-slate-300 px-3 py-2 text-right">

                    <input
                        type="hidden"
                        name="splits[${member.id}][user_id]"
                        value="${member.id}">
                </div>
            </div>`
        );
    });

    splitContainer.insertAdjacentHTML(
        'beforeend',
        `<div class="mt-5 rounded-xl border border-slate-200 p-4">
            <div class="flex justify-between text-sm">
                <span class="text-slate-500">Expense amount</span>
                <span class="font-medium">RM ${amount.toFixed(2)}</span>
            </div>

            <div class="mt-2 flex justify-between text-sm">
                <span class="text-slate-500">Custom total</span>
                <span id="customTotal" class="font-medium">RM 0.00</span>
            </div>

            <div class="mt-3 border-t border-slate-200 pt-3">
                <div class="flex justify-between">
                    <span class="text-slate-600">Remaining</span>
                    <span id="customRemaining" class="font-semibold">
                        RM 0.00
                    </span>
                </div>
            </div>
        </div>`
    );

    document.querySelectorAll('.custom-split-input').forEach(input => {
        input.addEventListener('input', updateCustomSummary);
    });

    updateCustomSummary();
}


/* Custom Summary */

function getCustomTotal() {
    return [...document.querySelectorAll('.custom-split-input')]
        .reduce((total, input) => {
            return total + (parseFloat(input.value) || 0);
        }, 0);
}

function updateCustomSummary() {
    const amount = parseFloat(amountInput.value) || 0;
    const total = getCustomTotal();

    const customTotal = $('customTotal');
    const customRemaining = $('customRemaining');

    if (customTotal) {
        customTotal.textContent = `RM ${total.toFixed(2)}`;
    }

    if (customRemaining) {
        customRemaining.textContent =
            `RM ${(amount - total).toFixed(2)}`;
    }
}


/* Summary */

function updateSummary() {
    const amount = parseFloat(amountInput.value) || 0;

    summaryAmount.textContent = `RM ${amount.toFixed(2)}`;
    summaryMembers.textContent = members.length;
    summarySplit.textContent = splitMethod;
}

amountInput.addEventListener('input', () => {
    renderSplit();
    updateSummary();
});


/* Validation */

form.addEventListener('submit', event => {
    if (splitMethod !== 'Custom') {
        return;
    }

    const amount = parseFloat(amountInput.value) || 0;
    const total = getCustomTotal();

    if (Math.abs(total - amount) > 0.01) {
        event.preventDefault();

        alert(
            `Custom split total must equal RM ${amount.toFixed(2)}`
        );
    }
});


/* Initial Load */

selectCategory(expense.category);
updateSplitButtons();
loadMembers();
updateSummary();

</script>

@endif

@endsection