<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Employee;
use App\Models\Vacation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VacationController extends Controller
{
    public function index()
    {
        $current_month = Carbon::now()->month;

        $vacations = Employee::select('employees.id', 'employees.name', DB::raw('total_vacations.total as total_vacations'))
            ->join(
                DB::raw("(SELECT employee_id, COUNT(*) as total FROM vacations WHERE MONTH(created_at) = $current_month GROUP BY employee_id) as total_vacations"),
                'employees.id',
                '=',
                'total_vacations.employee_id'
            )
            ->paginate(10);

        return view('admin.vacation.index', compact('vacations'));
    }



    public function create()
    {
        $employees = Employee::all();
        return view('admin.vacation.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
        ]);

        $vacation_data = $request->all();
        $vacation_data['created_at'] = now();

        Vacation::create($vacation_data);

        return redirect()->route('admin.vacations.index')->with('success', __('keywords.vacation.created'));
    }

    public function show(Vacation $vacation)
    {
        $current_month = Carbon::now()->month;
        $current_year = Carbon::now()->year;

        $employee = $vacation->employee;
        $month_vacations = Vacation::where('employee_id', $employee->id)->whereMonth('created_at', $current_month)->get();
        $year_vacations = Vacation::where('employee_id', $employee->id)->whereYear('created_at', $current_year)->get();

        return view('admin.vacation.show', compact('vacation', 'employee', 'month_vacations', 'year_vacations'));
    }

    public function edit(Vacation $vacation)
    {
        $employees = Employee::all();
        return view('admin.vacation.edit', compact('vacation', 'employees'));
    }

    public function update(Request $request, Vacation $vacation)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
        ]);

        $vacation->update($request->all());

        return redirect()->route('admin.vacations.index')->with('success', __('keywords.vacation.updated'));
    }

    public function destroy(vacation $vacation)
    {
        try {
            $vacation->delete();
            return redirect()->route('admin.vacations.index')->with('success', __('keywords.vacation.deleted'));
        } catch (Exception $th) {
            return redirect()->route('admin.vacations.index')->with('error', __('keywords.not_deleted'));
        }
    }
}
