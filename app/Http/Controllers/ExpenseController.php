<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Employee;
use Illuminate\Http\Request;
use App\Models\ExpenseService;
use App\Models\ExpenseCategory;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    public function index()
    {
        $todayExpenses = Expense::whereDate('created_at', today())->get();
        return view('admin.expenses.index', compact('todayExpenses'));
    }

    public function create()
    {
        return view('admin.expenses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:expense_categories,id',
            'price' => 'required|numeric|min:0',
            'note' => 'nullable|string'
        ]);

        try {
            Expense::create($request->only('category_id', 'price','note'));
            return redirect()->route('admin.expenses.index')->with('success', __('keywords.expense.created'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => __('keywords.expense.error_creation')]);
        }
    }

    public function show(Expense $expense)
    {
        return view('admin.expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        $expense_categories = ExpenseCategory::all();
        return view('admin.expenses.edit', compact('expense', 'expense_categories'));
    }

    public function update(Request $request, Expense $expense)
    {
        $request->validate([
            'category_id' => 'required|exists:expense_categories,id',
            'price' => 'required|numeric|min:0',
            'note' => 'nullable|string'
        ]);

        try {
            $expense->update($request->only('category_id', 'price','note'));
            return redirect()->route('admin.expenses.index')->with('success', __('keywords.expense.updated'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => __('keywords.expense.error_update')]);
        }
    }

    public function destroy(Expense $expense)
    {
        try {
            $expense->delete();
            return redirect()->route('admin.expenses.index')->with('success', __('keywords.expense.deleted'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => __('keywords.not_deleted')]);
        }
    }
}
