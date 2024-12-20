<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Borrow;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowController extends Controller
{
    public function index()
    {
        $current_month = Carbon::now()->month;

        $borrows = Employee::select(
                'employees.id',
                'employees.name',
                DB::raw('IFNULL(total_borrows.total, 0) as total_borrows')
            )
            ->leftJoin(
                DB::raw("(SELECT employee_id, SUM(amount) as total
                        FROM borrows
                        WHERE MONTH(created_at) = $current_month
                        GROUP BY employee_id) as total_borrows"),
                'employees.id',
                '=',
                'total_borrows.employee_id'
            )
            ->paginate(10);

        return view('admin.borrow.index', compact('borrows'));
    }



    public function create()
    {
        $employees = Employee::all();
        return view('admin.borrow.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'amount' => 'required'
        ]);

        $borrowData = $request->all();
        $borrowData['created_at'] = now();

        Borrow::create($borrowData);

        return redirect()->route('admin.borrows.index')->with('success', __('keywords.borrow.created'));
    }

    public function show(Borrow $borrow)
    {
        $current_month = Carbon::now()->month;
        $current_year = Carbon::now()->year;

        $employee = $borrow->employee;
        $month_borrows = Borrow::where('employee_id', $employee->id)->whereMonth('created_at', $current_month)->get();
        $year_borrows = Borrow::where('employee_id', $employee->id)->whereYear('created_at', $current_year)->get();

        return view('admin.borrow.show', compact('borrow', 'employee', 'month_borrows', 'year_borrows'));
    }

    public function edit(Borrow $borrow)
    {
        $employees = Employee::all();
        return view('admin.borrow.edit', compact('borrow', 'employees'));
    }

    public function update(Request $request, Borrow $borrow)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'amount' => 'required'
        ]);

        $borrow->update($request->all());

        return redirect()->route('admin.borrows.index')->with('success', __('keywords.borrow.updated'));
    }

    public function destroy(Borrow $borrow)
    {
        try {
            $borrow->delete();
            return redirect()->route('admin.borrows.index')->with('success', __('keywords.borrow.deleted'));
        } catch (Exception $th) {
            return redirect()->route('admin.borrows.index')->with('error', __('keywords.not_deleted'));
        }
    }
}
