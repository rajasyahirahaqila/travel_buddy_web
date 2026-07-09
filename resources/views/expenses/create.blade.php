@extends('layouts.app')

@section('content')

<div class="mx-auto max-w-5xl">

    {{-- Header --}}
    <div class="mb-8">
        <a href="{{ route('wallet') }}"
           class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
            ← Back to Expenses
        </a>

        <h1 class="mt-3 text-3xl font-bold text-slate-900">
            Add Expense
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Record and split a new trip expense
        </p>
    </div>

    @if ($error)
        <div class="mb-6 rounded-xl border border-red-200
                    bg-red-50 px-4 py-3 text-red-700">
            {{ $error }}
        </div>
    @endif

    <form id="expenseForm">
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

                            <input id="amount" type="number" min="0" step="0.01"
                                   placeholder="0.00"
                                   class="w-full border-0 bg-transparent px-0 py-4
                                          text-2xl font-bold focus:ring-0">
                        </div>
                    </div>

                    <div class="mb-6">
                        <label for="expense_name"
                               class="mb-2 block text-sm font-medium text-slate-700">
                            What was it for?
                        </label>

                        <input id="expense_name" type="text"
                               placeholder="e.g. Dinner, Hotel, Transport"
                               class="w-full rounded-xl border border-slate-300
                                      px-4 py-3 focus:border-indigo-500
                                      focus:ring-indigo-500">
                    </div>

                    <div class="mb-6">
                        <label for="trip_id"
                               class="mb-2 block text-sm font-medium text-slate-700">
                            Trip
                        </label>

                        <select id="trip_id"
                                class="w-full rounded-xl border border-slate-300
                                       px-4 py-3 focus:border-indigo-500
                                       focus:ring-indigo-500">
                            <option value="">Select a trip</option>

                            @foreach ($trips as $trip)
                                <option
                                    value="{{ $trip['id'] }}"
                                    data-destination="{{ $trip['destination'] ?? '' }}">
                                    {{ $trip['trip_name'] ?? 'Untitled Trip' }}
                                </option>
                            @endforeach
                        </select>

                        <p id="destinationText"
                           class="mt-2 hidden text-sm text-slate-500">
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
                                           border-slate-200 bg-white px-3 py-4
                                           text-sm font-medium text-slate-600
                                           transition hover:border-indigo-300">
                                    {{ $category }}
                                </button>
                            @endforeach
                        </div>

                        <input id="category" type="hidden" value="Food">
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
                            Select a trip first.
                        </p>
                    </div>
                </div>

                {{-- Split Method --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="mb-5 text-lg font-semibold text-slate-900">
                        Split method
                    </h2>

                    <div class="mb-6 grid grid-cols-2 rounded-xl bg-slate-100 p-1">
                        <button id="equalButton" type="button"
                                class="rounded-lg bg-white px-4 py-3
                                       font-semibold text-slate-900 shadow-sm">
                            Equal
                        </button>

                        <button id="customButton" type="button"
                                class="rounded-lg px-4 py-3
                                       font-medium text-slate-500">
                            Custom
                        </button>
                    </div>

                    <div id="splitContainer">
                        <p class="text-sm text-slate-500">
                            Select a trip to view members.
                        </p>
                    </div>
                </div>

                {{-- Notes --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="mb-2 text-lg font-semibold text-slate-900">
                        Notes
                    </h2>

                    <p class="mb-5 text-sm text-slate-500">
                        Add any additional information about this expense
                    </p>

                    <textarea id="notes" rows="4"
                              placeholder="Add notes (optional)"
                              class="w-full rounded-xl border border-slate-300
                                     px-4 py-3 focus:border-indigo-500
                                     focus:ring-indigo-500"></textarea>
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
                                RM 0.00
                            </span>
                        </div>

                        <div class="flex justify-between gap-4">
                            <span class="text-sm text-slate-500">Members</span>
                            <span id="summaryMembers"
                                  class="font-semibold text-slate-900">
                                0
                            </span>
                        </div>

                        <div class="flex justify-between gap-4">
                            <span class="text-sm text-slate-500">
                                Split Method
                            </span>
                            <span id="summarySplit"
                                  class="font-semibold text-slate-900">
                                Equal
                            </span>
                        </div>
                    </div>

                    <div class="my-6 border-t border-slate-200"></div>

                    <button id="saveButton" type="submit"
                            class="w-full rounded-xl bg-emerald-500 px-5 py-4
                                   font-semibold text-white transition
                                   hover:bg-emerald-600">
                        Add Expense • RM 0.00
                    </button>

                    <a href="{{ route('wallet') }}"
                       class="mt-3 block w-full rounded-xl border
                              border-slate-300 px-5 py-3 text-center
                              font-medium text-slate-700 hover:bg-slate-50">
                        Cancel
                    </a>
                </div>
            </div>

        </div>
    </form>
</div>

<script>
const $ = id => document.getElementById(id);

const form = $('expenseForm');
const tripSelect = $('trip_id');
const amountInput = $('amount');
const destinationText = $('destinationText');
const payersContainer = $('payersContainer');
const splitContainer = $('splitContainer');
const categoryInput = $('category');
const equalButton = $('equalButton');
const customButton = $('customButton');
const summaryAmount = $('summaryAmount');
const summaryMembers = $('summaryMembers');
const summarySplit = $('summarySplit');
const saveButton = $('saveButton');

const payerEmpty =
    '<p class="text-sm text-slate-500">Select a trip first.</p>';

const splitEmpty =
    '<p class="text-sm text-slate-500">' +
    'Select a trip to view members.</p>';

let members = [];
let selectedPayer = null;
let splitMethod = 'Equal';


/* Category */

function selectCategory(category) {
    categoryInput.value = category;

    document.querySelectorAll('.category-button').forEach(button => {
        const selected = button.dataset.category === category;

        button.className = selected
            ? 'category-button rounded-xl border border-orange-400 ' +
              'bg-orange-50 px-3 py-4 text-sm font-medium text-orange-600'
            : 'category-button rounded-xl border border-slate-200 ' +
              'bg-white px-3 py-4 text-sm font-medium text-slate-600 ' +
              'transition hover:border-indigo-300';
    });
}

document.querySelectorAll('.category-button').forEach(button => {
    button.addEventListener('click', () => {
        selectCategory(button.dataset.category);
    });
});

selectCategory('Food');


/* Trip Members */

tripSelect.addEventListener('change', async () => {
    const tripId = tripSelect.value;
    const option = tripSelect.options[tripSelect.selectedIndex];

    members = [];
    selectedPayer = null;

    if (!tripId) {
        destinationText.classList.add('hidden');
        payersContainer.innerHTML = payerEmpty;
        splitContainer.innerHTML = splitEmpty;
        updateSummary();
        return;
    }

    destinationText.textContent =
        `Destination: ${option.dataset.destination}`;

    destinationText.classList.remove('hidden');

    payersContainer.innerHTML =
        '<p class="text-sm text-slate-500">Loading members...</p>';

    try {
        const response = await fetch(
            `http://127.0.0.1:8000/api/trips/${tripId}/members`
        );

        if (!response.ok) {
            throw new Error('Could not load members.');
        }

        members = await response.json();

        if (!members.length) {
            payersContainer.innerHTML =
                '<p class="text-sm text-red-500">' +
                'No members found for this trip.</p>';

            renderSplit();
            updateSummary();
            return;
        }

        selectedPayer = members[0];

        renderPayers();
        renderSplit();
        updateSummary();

    } catch (error) {
        payersContainer.innerHTML =
            '<p class="text-sm text-red-500">' +
            'Could not load trip members.</p>';
    }
});


/* Payers */

function renderPayers() {
    payersContainer.innerHTML = '';

    members.forEach(member => {
        const button = document.createElement('button');
        const selected = selectedPayer?.id === member.id;

        button.type = 'button';
        button.textContent = member.name;

        button.className = selected
            ? 'rounded-full bg-slate-900 px-5 py-2 ' +
              'text-sm font-medium text-white'
            : 'rounded-full bg-slate-100 px-5 py-2 ' +
              'text-sm font-medium text-slate-700 hover:bg-slate-200';

        button.addEventListener('click', () => {
            selectedPayer = member;
            renderPayers();
        });

        payersContainer.appendChild(button);
    });
}


/* Split Method */

function setSplitMethod(method) {
    splitMethod = method;

    const active =
        'rounded-lg bg-white px-4 py-3 ' +
        'font-semibold text-slate-900 shadow-sm';

    const inactive =
        'rounded-lg px-4 py-3 font-medium text-slate-500';

    equalButton.className =
        method === 'Equal' ? active : inactive;

    customButton.className =
        method === 'Custom' ? active : inactive;

    renderSplit();
    updateSummary();
}

equalButton.addEventListener('click', () => {
    setSplitMethod('Equal');
});

customButton.addEventListener('click', () => {
    setSplitMethod('Custom');
});


/* Split Details */

function renderSplit() {
    if (!members.length) {
        splitContainer.innerHTML = splitEmpty;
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

    splitContainer.innerHTML =
        `<p class="mb-4 text-sm text-slate-500">
            Split equally between ${members.length} members
        </p>`;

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
                        data-member-id="${member.id}"
                        class="custom-split-input w-28 rounded-lg
                               border border-slate-300 px-3 py-2 text-right"
                        placeholder="0.00">
                </div>
            </div>`
        );
    });

    splitContainer.insertAdjacentHTML(
        'beforeend',
        `<div class="mt-5 rounded-xl border border-slate-200 p-4">
            <div class="flex justify-between text-sm">
                <span class="text-slate-500">Expense amount</span>
                <span class="font-medium">
                    RM ${amount.toFixed(2)}
                </span>
            </div>

            <div class="mt-2 flex justify-between text-sm">
                <span class="text-slate-500">Custom total</span>
                <span id="customTotal" class="font-medium">
                    RM 0.00
                </span>
            </div>

            <div class="mt-3 border-t border-slate-200 pt-3">
                <div class="flex justify-between">
                    <span class="text-slate-600">Remaining</span>
                    <span id="customRemaining" class="font-semibold">
                        RM ${amount.toFixed(2)}
                    </span>
                </div>
            </div>
        </div>`
    );

    document.querySelectorAll('.custom-split-input').forEach(input => {
        input.addEventListener('input', updateCustomSummary);
    });
}

function updateCustomSummary() {
    const amount = parseFloat(amountInput.value) || 0;

    const total = [...document.querySelectorAll('.custom-split-input')]
        .reduce((sum, input) => {
            return sum + (parseFloat(input.value) || 0);
        }, 0);

    $('customTotal').textContent = `RM ${total.toFixed(2)}`;
    $('customRemaining').textContent =
        `RM ${(amount - total).toFixed(2)}`;
}


/* Summary */

function updateSummary() {
    const amount = parseFloat(amountInput.value) || 0;

    summaryAmount.textContent = `RM ${amount.toFixed(2)}`;
    summaryMembers.textContent = members.length;
    summarySplit.textContent = splitMethod;
    saveButton.textContent =
        `Add Expense • RM ${amount.toFixed(2)}`;
}

amountInput.addEventListener('input', () => {
    renderSplit();
    updateSummary();
});


/* Submit Expense */

form.addEventListener('submit', async event => {
    event.preventDefault();

    const title = $('expense_name').value.trim();
    const amount = parseFloat(amountInput.value);
    const tripId = tripSelect.value;
    const option = tripSelect.options[tripSelect.selectedIndex];

    if (!title) {
        alert('Please enter the expense name.');
        return;
    }

    if (!amount || amount <= 0) {
        alert('Please enter a valid amount.');
        return;
    }

    if (!tripId) {
        alert('Please select a trip.');
        return;
    }

    if (!members.length) {
        alert('This trip has no members.');
        return;
    }

    if (!selectedPayer) {
        alert('Please select who paid.');
        return;
    }

    const splits = getCustomSplits(amount);

    if (splits === false) {
        return;
    }

    const data = {
        title,
        amount,
        category: categoryInput.value,
        country: option.dataset.destination,
        paid_by: selectedPayer.name,
        split_method: splitMethod,
        notes: $('notes').value.trim(),
        splits
    };

    saveButton.disabled = true;
    saveButton.textContent = 'Saving Expense...';

    try {
        const response = await fetch(
            'http://127.0.0.1:8000/api/expenses',
            {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            }
        );

        const result = await response.json();

        if (!response.ok) {
            throw new Error(
                result.message || 'Could not save expense.'
            );
        }

        alert('Expense added successfully!');
        window.location.href = "{{ route('wallet') }}";

    } catch (error) {
        console.error(error);
        alert(error.message);

        saveButton.disabled = false;
        updateSummary();
    }
});

function getCustomSplits(amount) {
    if (splitMethod !== 'Custom') {
        return [];
    }

    const splits = [
        ...document.querySelectorAll('.custom-split-input')
    ].map(input => ({
        user_id: Number(input.dataset.memberId),
        amount: parseFloat(input.value) || 0
    }));

    const total = splits.reduce(
        (sum, split) => sum + split.amount,
        0
    );

    if (Math.abs(total - amount) > 0.01) {
        alert(
            `Custom split total must equal RM ${amount.toFixed(2)}`
        );

        return false;
    }

    return splits;
}

</script>

@endsection