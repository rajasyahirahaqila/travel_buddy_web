<?php

namespace App\Http\Controllers;

use App\Services\ExpenseService;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(
        Request $request,
        ExpenseService $expenseService
    ) {
        try {
            $expenses = $expenseService->getExpenses();
            $trips = $expenseService->getTrips();
            $tripId = $request->query('trip_id');

            if ($tripId) {
                $expenses = collect($expenses)
                    ->where('trip_id', $tripId)
                    ->values()
                    ->all();
            }

            return view('expenses.index', [
                'expenses' => $expenses,
                'trips' => $trips,
                'tripId' => $tripId,
                'error' => null,
            ]);
        } catch (\Throwable $e) {
            return view('expenses.index', [
                'expenses' => [],
                'trips' => [],
                'tripId' => null,
                'error' => 'Could not load expenses.',
            ]);
        }
    }

    public function create(
        ExpenseService $expenseService
    ) {
        try {
            $trips = $expenseService->getTrips();

            return view('expenses.create', [
                'trips' => $trips,
                'error' => null,
            ]);
        } catch (\Throwable $e) {
            return view('expenses.create', [
                'trips' => [],
                'error' => 'Could not load trips.',
            ]);
        }
    }

    public function show(
        int $id,
        ExpenseService $expenseService
    ) {
        try {
            $expense = $expenseService->getExpense($id);

            return view('expenses.show', [
                'expense' => $expense,
                'error' => null,
            ]);
        } catch (\Throwable $e) {
            return view('expenses.show', [
                'expense' => null,
                'error' => 'Could not load the expense.',
            ]);
        }
    }

    public function edit(
        int $id,
        ExpenseService $expenseService
    ) {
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
                'error' => 'Could not load the expense.',
            ]);
        }
    }

    public function update(
        Request $request,
        int $id,
        ExpenseService $expenseService
    ) {
        try {
            $data = [
                'title' => $request->title,
                'amount' => $request->amount,
                'category' => $request->category,
                'country' => $request->country,
                'paid_by' => $request->paid_by,
                'split_method' => $request->split_method,
                'notes' => $request->notes,
                'splits' => $request->splits ?? [],
            ];

            $expenseService->updateExpense($id, $data);

            return redirect()
                ->route('expenses.show', $id)
                ->with(
                    'success',
                    'Expense updated successfully.'
                );
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Could not update the expense.'
                );
        }
    }

    public function destroy(
        int $id,
        ExpenseService $expenseService
    ) {
        try {
            $expenseService->deleteExpense($id);

            return redirect()
                ->route('wallet')
                ->with(
                    'success',
                    'Expense deleted successfully.'
                );
        } catch (\Throwable $e) {
            return redirect()
                ->route('expenses.show', $id)
                ->with(
                    'error',
                    'Could not delete the expense.'
                );
        }
    }
}