<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function index()
    {
        return response()->json(Budget::all());
    }

    public function show($id)
    {
        return response()->json(Budget::findOrFail($id));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:Income,Expense',
            'category' => 'nullable|string',
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'description' => 'nullable|string',
            'receipt_path' => 'nullable|string',
        ]);

        $budget = Budget::create($data);
        return response()->json($budget, 201);
    }

    public function update(Request $request, $id)
    {
        $budget = Budget::findOrFail($id);
        $budget->update($request->all());
        return response()->json($budget);
    }

    public function destroy($id)
    {
        Budget::findOrFail($id)->delete();
        return response()->noContent();
    }
}
