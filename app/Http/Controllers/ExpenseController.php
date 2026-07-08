<?php

namespace App\Http\Controllers;

use App\Services\ExpenseService;

class ExpenseController extends Controller
{
    public function index(ExpenseService $expenseService)
    {
        try {
            $expenses = $expenseService->getExpenses();

            return view('expenses.index', [
                'expenses' => $expenses,
                'error' => null,
            ]);
        } catch (\Throwable $e) {
            return view('expenses.index', [
                'expenses' => [],
                'error' => 'Could not reach the API. Make sure travel_buddy_api is running.',
            ]);
        }
    }

    public function create(ExpenseService $expenseService)
    {
        try {
            $trips = $expenseService->getTrips();

            return view('expenses.create', [
                'trips' => $trips,
                'error' => null,
            ]);
        } catch (\Throwable $e) {
            return view('expenses.create', [
                'trips' => [],
                'error' => 'Could not load trips from the API.',
            ]);
        }
    }

        public function show(int $id, ExpenseService $expenseService)
    {
        try {
            $expense = $expenseService->getExpense($id);

            return view('expenses.show', [
                'expense' => $expense,
                'error' => null,
            ]);

        } catch (\Throwable $e) {

            return view('expenses.show', [
                'expense' => null,
                'error' => 'Could not load the expense from the API.',
            ]);
        }
    }

        public function edit(int $id, ExpenseService $expenseService)
    {
        try {
            $expense = $expenseService->getExpense($id);
            $trips = $expenseService->getTrips();

            return view('expenses.edit', [
                'expense' => $expense,
                'trips' => $trips,
                'error' => null,
            ]);

        } catch (\Throwable $e) {

            return view('expenses.edit', [
                'expense' => null,
                'trips' => [],
                'error' => 'Could not load the expense from the API.',
            ]);
        }
    }

        public function update(
        \Illuminate\Http\Request $request,
        int $id,
        ExpenseService $expenseService
    )
    {
        try {

            $data = [
                'title' => $request->title,
                'amount' => $request->amount,
                'category' => $request->category,
                'country' => $request->country,
                'paid_by' => $request->paid_by,
                'split_method' => $request->split_method,
                'splits' => $request->splits ?? [],
            ];

            $expenseService->updateExpense($id, $data);

            return redirect()
                ->route('expenses.show', $id)
                ->with('success', 'Expense updated successfully.');

        } catch (\Throwable $e) {

            return back()
                ->withInput()
                ->with('error', 'Could not update the expense.');
        }
    }


    public function destroy(int $id, ExpenseService $expenseService)
{
    try {
        $expenseService->deleteExpense($id);

        return redirect()
            ->route('wallet')
            ->with('success', 'Expense deleted successfully.');

    } catch (\Throwable $e) {
        return redirect()
            ->route('expenses.show', $id)
            ->with('error', 'Could not delete the expense.');
    }
}
}