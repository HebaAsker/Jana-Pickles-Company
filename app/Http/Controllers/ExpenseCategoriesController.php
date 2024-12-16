<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use Illuminate\Http\Request;

class ExpenseCategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $expense_categories = ExpenseCategory::paginate(10);
        return view('admin.expenses_category.index', compact('expense_categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.expenses_category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        ExpenseCategory::create($request->only('name'));

        return redirect()->route('admin.expense_categories.index')->with('success', __('keywords.expenses_category.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(ExpenseCategory $expense_category)
    {
        return view('admin.expenses_category.show', compact('expense_category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ExpenseCategory $expense_category)
    {
        return view('admin.expenses_category.edit', compact('expense_category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ExpenseCategory $expense_category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $expense_category->update($request->only('name'));

        return redirect()->route('admin.expense_categories.index')->with('success', __('keywords.expenses_category.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ExpenseCategory $expense_category)
    {
        try {
            $expense_category->delete();
            return redirect()->route('admin.expense_categories.index')->with('success', __('keywords.expenses_category.deleted'));
        } catch (\Throwable $th) {
            return redirect()->route('admin.expense_categories.index')->with('error', __('keywords.not_deleted'));
        }
    }
}
