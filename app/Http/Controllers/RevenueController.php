<?php

namespace App\Http\Controllers;

use App\Models\Borrow;
use App\Models\Revenue;
use App\Models\Employee;
use Illuminate\Http\Request;
use App\Models\ExpenseCategory;

class RevenueController extends Controller
{
    public function index(Request $request)
    {
        $query = Revenue::query();

        if ($request->has('month') && $request->has('year')) {
            $month = $request->month;
            $year = $request->year??2024;
            $query->whereYear('created_at', $year)->whereMonth('created_at', $month);
        }

        $revenues = $query->paginate(10);
        $total_prices = Revenue::sum('price');
        return view('admin.revenue.index', get_defined_vars());
    }

    public function create()
    {
        $employees = Employee::all();
        $categories = ExpenseCategory::all();
        return view('admin.revenue.create',compact('employees','categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'category_id' => 'required|exists:expense_categories,id',
            'price' => 'required|numeric',
            'note' => 'nullable| string'
        ]);

        $revenueData = $request->all();
        Revenue::create($revenueData);

        $borrow = Borrow::where('employee_id', $request->employee_id)->first();

        if ($borrow) {

            $newAmount = $borrow->amount - $request->price;

            if ($newAmount >= 0) {

                $borrow->delete();
            } else {
          
                $borrow->update(['amount' => $newAmount]);
            }
        }

        return redirect()->route('admin.revenues.index')->with('success', __('keywords.revenue.created'));
    }

    public function show(Revenue $revenue)
    {
        return view('admin.revenue.show', compact('revenue'));
    }

    public function edit(Revenue $revenue)
    {
        $expense_categories = ExpenseCategory::all();
        return view('admin.revenue.edit', compact('revenue', 'expense_categories'));
    }

    public function update(Request $request, Revenue $revenue)
    {
        $request->validate([
            'category_id' => 'required|exists:expense_categories,id',
            'employee_id' => 'nullable|exists:employees,id',
            'price' => 'required|numeric|min:0',
            'note' => 'nullable|string'
        ]);

        try {
            $revenue->update($request->only('category_id', 'price','note'));
            return redirect()->route('admin.revenues.index')->with('success', __('keywords.revenue.updated'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => __('keywords.revenue.error_update')]);
        }
    }

    public function destroy(Revenue $revenue)
    {
        try {
            $revenue->delete();
            return redirect()->route('admin.revenues.index')->with('success', __('keywords.revenue.deleted'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => __('keywords.not_deleted')]);
        }
    }
}
