<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Revenue;
use Illuminate\Http\Request;
use App\Models\ExpenseCategory;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Revenue::query();

        if ($request->has('month') && $request->has('year')) {
            $month = $request->month;
            $year = $request->year;
            $query->whereYear('created_at', $year)->whereMonth('created_at', $month);
        }

        $revenues = $query->paginate(10);
        $total_prices = Revenue::sum('price');
        return view('admin.expenses.index', get_defined_vars());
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
        ]);

        try {
            Revenue::create($request->only('category_id', 'price','employee_id'));
            return redirect()->route('admin.expenses.index')->with('success', __('keywords.expense.created'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => __('keywords.expense.error_creation')]);
        }
    }

    public function show(Expense $expense)
    {
        return view('admin.expenses.show', compact('expense'));
    }

    public function edit(Revenue $revenue)
    {
        $expense_categories = ExpenseCategory::all();
        return view('admin.expenses.edit', compact('revenue', 'expense_categories'));
    }

    public function update(Request $request, Revenue $revenue)
    {
        $request->validate([
            'category_id' => 'required|exists:expense_categories,id',
            'price' => 'required|numeric|min:0',
        ]);

        try {
            $revenue->update($request->only('category_id', 'price','employee_id'));
            return redirect()->route('admin.expenses.index')->with('success', __('keywords.expense.updated'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => __('keywords.expense.error_update')]);
        }
    }

    public function destroy(Revenue $revenue)
    {
        try {
            $revenue->delete();
            return redirect()->route('admin.expenses.index')->with('success', __('keywords.expense.deleted'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => __('keywords.not_deleted')]);
        }
    }
}
