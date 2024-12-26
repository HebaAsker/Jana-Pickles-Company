<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Absence;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AbsenceController extends Controller
{
    public function index()
    {
        $current_month = Carbon::now()->month;

        $absences = Employee::select('employees.id', 'employees.name', DB::raw('total_absences.total as total_absences'))
            ->join(
                DB::raw("(SELECT employee_id, COUNT(*) as total FROM absences WHERE MONTH(date) = $current_month GROUP BY employee_id) as total_absences"),
                'employees.id',
                '=',
                'total_absences.employee_id'
            )
            ->paginate(10);

        return view('admin.absence.index', compact('absences'));
    }



    public function create()
    {
        $employees = Employee::all();
        return view('admin.absence.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
        ]);

        $absenceData = $request->all();
        $absenceData['created_at'] = now();

        Absence::create($absenceData);

        return redirect()->route('admin.absences.index')->with('success', __('keywords.absence.created'));
    }

    public function show(Absence $absence)
    {
        $current_month = Carbon::now()->month;
        $current_year = Carbon::now()->year;

        $employee = $absence->employee;
        $month_absences = Absence::where('employee_id', $employee->id)->whereMonth('date', $current_month)->get();
        $year_absences = Absence::where('employee_id', $employee->id)->whereYear('date', $current_year)->get();

        return view('admin.absence.show', compact('absence', 'employee', 'month_absences', 'year_absences'));
    }

    public function edit(Absence $absence)
    {
        $employees = Employee::all();
        return view('admin.absence.edit', compact('absence', 'employees'));
    }

    public function update(Request $request, Absence $absence)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
        ]);

        $absence->update($request->all());

        return redirect()->route('admin.absences.index')->with('success', __('keywords.absence.updated'));
    }

    public function destroy(Absence $absence)
    {
        try {
            $absence->delete();
            return redirect()->route('admin.absences.index')->with('success', __('keywords.absence.deleted'));
        } catch (Exception $th) {
            return redirect()->route('admin.absences.index')->with('error', __('keywords.not_deleted'));
        }
    }

    public function search(Request $request)
    {
        $name = $request->input('name');
        $current_month = Carbon::now()->month;

        $absences = Employee::select('employees.id', 'employees.name', DB::raw('total_absences.total as total_absences'))
            ->join(
                DB::raw("(SELECT employee_id, COUNT(*) as total FROM absences WHERE MONTH(date) = $current_month GROUP BY employee_id) as total_absences"),
                'employees.id',
                '=',
                'total_absences.employee_id'
            )
            ->where('employees.name', 'like', "%{$name}%")
            ->paginate(10);

        return response()->json($absences);
    }
}
