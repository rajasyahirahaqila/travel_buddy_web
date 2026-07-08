@extends('layouts.app')

@section('content')

<div class="max-w-5xl mx-auto">

    {{-- HEADER --}}
    <div class="mb-8">
        <a
            href="{{ route('wallet') }}"
            class="text-sm font-medium text-indigo-600 hover:text-indigo-800"
        >
            ← Back to Expenses
        </a>

        <h1 class="mt-3 text-3xl font-bold text-slate-900">
            Add Expense
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Record and split a new trip expense
        </p>
    </div>


    {{-- ERROR --}}
    @if ($error)
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-700">
            {{ $error }}
        </div>
    @endif


    <form id="expenseForm">

        <div class="grid gap-6 lg:grid-cols-3">

            {{-- LEFT SIDE --}}
            <div class="space-y-6 lg:col-span-2">

                {{-- MAIN EXPENSE INFORMATION --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6">

                    <h2 class="mb-6 text-lg font-semibold text-slate-900">
                        Expense Information
                    </h2>


                    {{-- AMOUNT --}}
                    <div class="mb-6">

                        <label
                            for="amount"
                            class="mb-2 block text-sm font-medium text-slate-700"
                        >
                            Amount
                        </label>

                        <div class="flex items-center rounded-xl border border-slate-300 focus-within:border-indigo-500">

                            <span class="px-4 text-lg font-semibold text-slate-500">
                                RM
                            </span>

                            <input
                                id="amount"
                                name="amount"
                                type="number"
                                min="0"
                                step="0.01"
                                placeholder="0.00"
                                class="w-full border-0 bg-transparent px-0 py-4 text-2xl font-bold focus:ring-0"
                            >

                        </div>

                    </div>


                    {{-- EXPENSE NAME --}}
                    <div class="mb-6">

                        <label
                            for="expense_name"
                            class="mb-2 block text-sm font-medium text-slate-700"
                        >
                            What was it for?
                        </label>

                        <input
                            id="expense_name"
                            name="expense_name"
                            type="text"
                            placeholder="e.g. Dinner, Hotel, Transport"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-indigo-500 focus:ring-indigo-500"
                        >

                    </div>


                    {{-- TRIP --}}
                    <div class="mb-6">

                        <label
                            for="trip_id"
                            class="mb-2 block text-sm font-medium text-slate-700"
                        >
                            Trip
                        </label>

                        <select
                            id="trip_id"
                            name="trip_id"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-indigo-500 focus:ring-indigo-500"
                        >

                            <option value="">
                                Select a trip
                            </option>

                            @foreach ($trips as $trip)

                                <option
                                    value="{{ $trip['id'] }}"
                                    data-destination="{{ $trip['destination'] ?? '' }}"
                                >
                                    {{ $trip['trip_name'] ?? 'Untitled Trip' }}
                                </option>

                            @endforeach

                        </select>

                        <p
                            id="destinationText"
                            class="mt-2 hidden text-sm text-slate-500"
                        ></p>

                    </div>


                    {{-- CATEGORY --}}
                    <div>

                        <label class="mb-3 block text-sm font-medium text-slate-700">
                            Category
                        </label>

                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-5">

                            @foreach (['Lodging', 'Food', 'Transport', 'Activities', 'Shopping'] as $category)

                                <button
                                    type="button"
                                    data-category="{{ $category }}"
                                    class="category-button rounded-xl border border-slate-200 bg-white px-3 py-4 text-sm font-medium text-slate-600 transition hover:border-indigo-300"
                                >
                                    {{ $category }}
                                </button>

                            @endforeach

                        </div>

                        <input
                            id="category"
                            name="category"
                            type="hidden"
                            value="Food"
                        >

                    </div>

                </div>


                {{-- PAID BY --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6">

                    <h2 class="mb-2 text-lg font-semibold text-slate-900">
                        Paid by
                    </h2>

                    <p class="mb-5 text-sm text-slate-500">
                        Select the member who paid for this expense
                    </p>

                    <div
                        id="payersContainer"
                        class="flex flex-wrap gap-3"
                    >

                        <p class="text-sm text-slate-500">
                            Select a trip first.
                        </p>

                    </div>

                    <input
                        id="paid_by"
                        name="paid_by"
                        type="hidden"
                    >

                </div>


                {{-- SPLIT METHOD --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6">

                    <h2 class="mb-5 text-lg font-semibold text-slate-900">
                        Split method
                    </h2>


                    {{-- EQUAL / CUSTOM BUTTONS --}}
                    <div class="mb-6 grid grid-cols-2 rounded-xl bg-slate-100 p-1">

                        <button
                            id="equalButton"
                            type="button"
                            class="split-button rounded-lg bg-white px-4 py-3 font-semibold text-slate-900 shadow-sm"
                        >
                            Equal
                        </button>

                        <button
                            id="customButton"
                            type="button"
                            class="split-button rounded-lg px-4 py-3 font-medium text-slate-500"
                        >
                            Custom
                        </button>

                    </div>

                    <input
                        id="split_method"
                        name="split_method"
                        type="hidden"
                        value="Equal"
                    >


                    {{-- SPLIT CONTENT --}}
                    <div id="splitContainer">

                        <p class="text-sm text-slate-500">
                            Select a trip to view members.
                        </p>

                    </div>

                </div>

            </div>

            {{-- NOTES --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6">

                <h2 class="mb-2 text-lg font-semibold text-slate-900">
                    Notes
                </h2>

                <p class="mb-5 text-sm text-slate-500">
                    Add any additional information about this expense
                </p>

                <textarea
                    id="notes"
                    name="notes"
                    rows="4"
                    placeholder="Add notes (optional)"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-indigo-500 focus:ring-indigo-500"
                ></textarea>

            </div>

            {{-- RIGHT SIDE --}}
            <div>

                <div class="sticky top-6 rounded-2xl border border-slate-200 bg-white p-6">

                    <h2 class="text-lg font-semibold text-slate-900">
                        Expense Summary
                    </h2>

                    <div class="mt-6 space-y-4">

                        <div class="flex justify-between gap-4">

                            <span class="text-sm text-slate-500">
                                Expense Amount
                            </span>

                            <span
                                id="summaryAmount"
                                class="font-semibold text-slate-900"
                            >
                                RM 0.00
                            </span>

                        </div>


                        <div class="flex justify-between gap-4">

                            <span class="text-sm text-slate-500">
                                Members
                            </span>

                            <span
                                id="summaryMembers"
                                class="font-semibold text-slate-900"
                            >
                                0
                            </span>

                        </div>


                        <div class="flex justify-between gap-4">

                            <span class="text-sm text-slate-500">
                                Split Method
                            </span>

                            <span
                                id="summarySplit"
                                class="font-semibold text-slate-900"
                            >
                                Equal
                            </span>

                        </div>

                    </div>


                    <div class="my-6 border-t border-slate-200"></div>


                    <button
                        id="saveButton"
                        type="submit"
                        class="w-full rounded-xl bg-emerald-500 px-5 py-4 font-semibold text-white transition hover:bg-emerald-600"
                    >
                        Add Expense • RM 0.00
                    </button>

                    <a
                        href="{{ route('wallet') }}"
                        class="mt-3 block w-full rounded-xl border border-slate-300 px-5 py-3 text-center font-medium text-slate-700 hover:bg-slate-50"
                    >
                        Cancel
                    </a>

                </div>

            </div>

        </div>

    </form>

</div>


<script>

    const tripSelect = document.getElementById('trip_id');
    const amountInput = document.getElementById('amount');

    const destinationText =
        document.getElementById('destinationText');

    const payersContainer =
        document.getElementById('payersContainer');

    const splitContainer =
        document.getElementById('splitContainer');

    const paidByInput =
        document.getElementById('paid_by');

    const categoryInput =
        document.getElementById('category');

    const splitMethodInput =
        document.getElementById('split_method');

    const equalButton =
        document.getElementById('equalButton');

    const customButton =
        document.getElementById('customButton');

    const summaryAmount =
        document.getElementById('summaryAmount');

    const summaryMembers =
        document.getElementById('summaryMembers');

    const summarySplit =
        document.getElementById('summarySplit');

    const saveButton =
        document.getElementById('saveButton');


    let members = [];

    let selectedPayer = null;

    let selectedSplitMethod = 'Equal';


    /*
    |--------------------------------------------------------------------------
    | CATEGORY
    |--------------------------------------------------------------------------
    */

    const categoryButtons =
        document.querySelectorAll('.category-button');


    function selectCategory(category) {

        categoryInput.value = category;


        categoryButtons.forEach(function (button) {

            if (button.dataset.category === category) {

                button.classList.add(
                    'border-orange-400',
                    'bg-orange-50',
                    'text-orange-600'
                );

                button.classList.remove(
                    'border-slate-200',
                    'bg-white',
                    'text-slate-600'
                );

            } else {

                button.classList.remove(
                    'border-orange-400',
                    'bg-orange-50',
                    'text-orange-600'
                );

                button.classList.add(
                    'border-slate-200',
                    'bg-white',
                    'text-slate-600'
                );

            }

        });

    }


    categoryButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            selectCategory(this.dataset.category);

        });

    });


    selectCategory('Food');


    /*
    |--------------------------------------------------------------------------
    | AMOUNT
    |--------------------------------------------------------------------------
    */

    amountInput.addEventListener('input', function () {

        updateSummary();

        renderSplit();

    });


    /*
    |--------------------------------------------------------------------------
    | TRIP
    |--------------------------------------------------------------------------
    */

    tripSelect.addEventListener('change', async function () {

        const tripId = this.value;

        const selectedOption =
            this.options[this.selectedIndex];


        members = [];

        selectedPayer = null;

        paidByInput.value = '';


        if (!tripId) {

            destinationText.classList.add('hidden');

            payersContainer.innerHTML =
                '<p class="text-sm text-slate-500">Select a trip first.</p>';

            splitContainer.innerHTML =
                '<p class="text-sm text-slate-500">Select a trip to view members.</p>';

            updateSummary();

            return;

        }


        const destination =
            selectedOption.dataset.destination;


        destinationText.textContent =
            'Destination: ' + destination;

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


            if (members.length === 0) {

                payersContainer.innerHTML =
                    '<p class="text-sm text-red-500">No members found for this trip.</p>';

                renderSplit();

                updateSummary();

                return;

            }


            selectedPayer = members[0];

            paidByInput.value = selectedPayer.id;


            renderPayers();

            renderSplit();

            updateSummary();


        } catch (error) {

            payersContainer.innerHTML =
                '<p class="text-sm text-red-500">Could not load trip members.</p>';

        }

    });


    /*
    |--------------------------------------------------------------------------
    | PAID BY
    |--------------------------------------------------------------------------
    */

    function renderPayers() {

        payersContainer.innerHTML = '';


        members.forEach(function (member) {

            const button =
                document.createElement('button');


            button.type = 'button';

            button.textContent = member.name;


            const selected =
                selectedPayer &&
                selectedPayer.id === member.id;


            button.className = selected

                ? 'rounded-full bg-slate-900 px-5 py-2 text-sm font-medium text-white'

                : 'rounded-full bg-slate-100 px-5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-200';


            button.addEventListener('click', function () {

                selectedPayer = member;

                paidByInput.value = member.id;

                renderPayers();

            });


            payersContainer.appendChild(button);

        });

    }


    /*
    |--------------------------------------------------------------------------
    | SPLIT METHOD
    |--------------------------------------------------------------------------
    */

    equalButton.addEventListener('click', function () {

        selectedSplitMethod = 'Equal';

        splitMethodInput.value = 'Equal';

        updateSplitButtons();

        renderSplit();

        updateSummary();

    });


    customButton.addEventListener('click', function () {

        selectedSplitMethod = 'Custom';

        splitMethodInput.value = 'Custom';

        updateSplitButtons();

        renderSplit();

        updateSummary();

    });


    function updateSplitButtons() {

        if (selectedSplitMethod === 'Equal') {

            equalButton.className =
                'rounded-lg bg-white px-4 py-3 font-semibold text-slate-900 shadow-sm';

            customButton.className =
                'rounded-lg px-4 py-3 font-medium text-slate-500';

        } else {

            equalButton.className =
                'rounded-lg px-4 py-3 font-medium text-slate-500';

            customButton.className =
                'rounded-lg bg-white px-4 py-3 font-semibold text-slate-900 shadow-sm';

        }

    }


    /*
    |--------------------------------------------------------------------------
    | RENDER SPLIT
    |--------------------------------------------------------------------------
    */

    function renderSplit() {

        splitContainer.innerHTML = '';


        if (members.length === 0) {

            splitContainer.innerHTML =
                '<p class="text-sm text-slate-500">Select a trip to view members.</p>';

            return;

        }


        const amount =
            parseFloat(amountInput.value) || 0;


        if (selectedSplitMethod === 'Equal') {

            const perPerson =
                amount / members.length;


            const description =
                document.createElement('p');


            description.className =
                'mb-4 text-sm text-slate-500';


            description.textContent =
                `Split equally between ${members.length} members`;


            splitContainer.appendChild(description);


            members.forEach(function (member) {

                const row =
                    document.createElement('div');


                row.className =
                    'mb-3 flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3';


                row.innerHTML = `

                    <span class="font-medium text-slate-700">
                        ${member.name}
                    </span>

                    <span class="font-semibold text-slate-900">
                        RM ${perPerson.toFixed(2)}
                    </span>

                `;


                splitContainer.appendChild(row);

            });

        } else {

            members.forEach(function (member) {

                const row =
                    document.createElement('div');


                row.className =
                    'mb-3 flex items-center gap-4 rounded-xl bg-slate-50 px-4 py-3';


                row.innerHTML = `

                    <span class="flex-1 font-medium text-slate-700">
                        ${member.name}
                    </span>

                    <div class="flex items-center">

                        <span class="mr-2 text-sm text-slate-500">
                            RM
                        </span>

                        <input
                            type="number"
                            min="0"
                            step="0.01"
                            data-member-id="${member.id}"
                            class="custom-split-input w-28 rounded-lg border border-slate-300 px-3 py-2 text-right"
                            placeholder="0.00"
                        >

                    </div>

                `;


                splitContainer.appendChild(row);

            });


            const summary =
                document.createElement('div');


            summary.id = 'customSummary';

            summary.className =
                'mt-5 rounded-xl border border-slate-200 p-4';


            summary.innerHTML = `

                <div class="flex justify-between text-sm">

                    <span class="text-slate-500">
                        Expense amount
                    </span>

                    <span class="font-medium">
                        RM ${amount.toFixed(2)}
                    </span>

                </div>

                <div class="mt-2 flex justify-between text-sm">

                    <span class="text-slate-500">
                        Custom total
                    </span>

                    <span id="customTotal" class="font-medium">
                        RM 0.00
                    </span>

                </div>

                <div class="mt-3 border-t border-slate-200 pt-3">

                    <div class="flex justify-between">

                        <span class="text-slate-600">
                            Remaining
                        </span>

                        <span id="customRemaining" class="font-semibold">
                            RM ${amount.toFixed(2)}
                        </span>

                    </div>

                </div>

            `;


            splitContainer.appendChild(summary);


            document
                .querySelectorAll('.custom-split-input')
                .forEach(function (input) {

                    input.addEventListener(
                        'input',
                        updateCustomSummary
                    );

                });

        }

    }


    /*
    |--------------------------------------------------------------------------
    | CUSTOM SUMMARY
    |--------------------------------------------------------------------------
    */

    function updateCustomSummary() {

        const amount =
            parseFloat(amountInput.value) || 0;


        let total = 0;


        document
            .querySelectorAll('.custom-split-input')
            .forEach(function (input) {

                total +=
                    parseFloat(input.value) || 0;

            });


        const remaining =
            amount - total;


        document.getElementById('customTotal').textContent =
            'RM ' + total.toFixed(2);


        document.getElementById('customRemaining').textContent =
            'RM ' + remaining.toFixed(2);

    }


    /*
    |--------------------------------------------------------------------------
    | SUMMARY
    |--------------------------------------------------------------------------
    */

    function updateSummary() {

        const amount =
            parseFloat(amountInput.value) || 0;


        summaryAmount.textContent =
            'RM ' + amount.toFixed(2);


        summaryMembers.textContent =
            members.length;


        summarySplit.textContent =
            selectedSplitMethod;


        saveButton.textContent =
            'Add Expense • RM ' + amount.toFixed(2);

    }


    /*
    |--------------------------------------------------------------------------
    | FORM
    |--------------------------------------------------------------------------
    */

    document
    .getElementById('expenseForm')
    .addEventListener('submit', async function (event) {

        event.preventDefault();

        const expenseName =
            document.getElementById('expense_name').value.trim();

        const amount =
            parseFloat(amountInput.value);

        const tripId =
            tripSelect.value;

        const selectedOption =
            tripSelect.options[tripSelect.selectedIndex];

        const country =
            selectedOption.dataset.destination;

        const category =
            categoryInput.value;


        // VALIDATION

        if (!expenseName) {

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


        if (members.length === 0) {

            alert('This trip has no members.');

            return;

        }


        if (!selectedPayer) {

            alert('Please select who paid.');

            return;

        }


        // CUSTOM SPLIT VALIDATION

        let customSplits = [];


        if (selectedSplitMethod === 'Custom') {

            let customTotal = 0;


            document
                .querySelectorAll('.custom-split-input')
                .forEach(function (input) {

                    const splitAmount =
                        parseFloat(input.value) || 0;


                    customTotal += splitAmount;


                    customSplits.push({

                        user_id: parseInt(input.dataset.memberId),

                        amount: splitAmount

                    });

                });


            if (Math.abs(customTotal - amount) > 0.01) {

                alert(
                    'Custom split total must equal RM ' +
                    amount.toFixed(2)
                );

                return;

            }

        }


        // DATA SENT TO EXISTING API

        const expenseData = {

        title: expenseName,

        amount: amount,

        category: category,

        country: country,

        paid_by: selectedPayer.name,

        split_method: selectedSplitMethod,

        notes: document.getElementById('notes').value.trim(),

        splits: customSplits

         };


        // DISABLE BUTTON WHILE SAVING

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

                    body: JSON.stringify(expenseData)
                }
            );


            const result = await response.json();


            if (!response.ok) {

                throw new Error(
                    result.message || 'Could not save expense.'
                );

            }


            alert('Expense added successfully!');


            window.location.href =
                "{{ route('wallet') }}";


        } catch (error) {

            console.error(error);

            alert(error.message);

            saveButton.disabled = false;

            updateSummary();

        }

    });

</script>

@endsection