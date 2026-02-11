<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function index()
    {
        $budgets = Budget::orderByDesc('date')->get();
        return view('budget', compact('budgets'));
    }

    public function create()
    {
        return view('budget');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:Income,Expense',
            'category' => 'nullable|string|max:255',
            'amount' => 'required|numeric',
            'date' => 'required|date|after_or_equal:today',
            'description' => 'nullable|string',
            'receipt_path' => 'nullable|string|max:255',
        ], [
            'date.after_or_equal' => 'Budget date must be today or a future date.',
        ]);

        Budget::create($data);
        return redirect()->route('budget.index')->with('status', 'Budget entry saved.');
    }

    public function edit(Budget $budget)
    {
        return view('budget', compact('budget'));
    }

    public function update(Request $request, Budget $budget)
    {
        $data = $request->validate([
            'type' => 'required|in:Income,Expense',
            'category' => 'nullable|string|max:255',
            'amount' => 'required|numeric',
            'date' => 'required|date|after_or_equal:today',
            'description' => 'nullable|string',
            'receipt_path' => 'nullable|string|max:255',
        ], [
            'date.after_or_equal' => 'Budget date must be today or a future date.',
        ]);

        $budget->update($data);
        return redirect()->route('budget.index')->with('status', 'Budget entry updated.');
    }

    public function destroy(Budget $budget)
    {
        $budget->delete();
        return redirect()->route('budget.index')->with('status', 'Budget entry deleted.');
    }
}
