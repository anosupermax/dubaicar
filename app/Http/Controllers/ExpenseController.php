<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Expense;
use App\Services\Money;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $expenses = Expense::latest()->paginate(15);
        $monthTotal = (int) Expense::whereMonth('expense_date', now()->month)->whereYear('expense_date', now()->year)->sum('amount_kobo');
        return view('expenses.index', compact('expenses', 'monthTotal'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'expense_date' => 'required|date', 'category' => 'required|string|max:100',
            'description' => 'required|string', 'amount' => 'required|numeric|min:1',
            'payment_method' => 'nullable|string', 'reference' => 'nullable|string|max:100',
        ]);
        $expense = Expense::create([
            ...collect($data)->except('amount')->toArray(),
            'amount_kobo' => Money::toKobo($data['amount']), 'recorded_by' => auth()->id(),
        ]);
        AuditLog::record(auth()->user(), 'Expense Recorded', 'Expense', $expense->id, null, $expense->toArray());
        return back()->with('success', 'Expense recorded.');
    }
}
