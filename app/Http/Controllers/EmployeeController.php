<?php
namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Absence;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::paginate(10);
        return view('admin.employee.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.employee.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => ['required', 'regex:/^(\+201|01|00201|201)[0-2,5]{1}[0-9]{8}$/'],
            'address' => 'nullable|string|max:255',
            'salary' => 'required|integer',
        ]);

        $employee = Employee::create($request->all());

        return redirect()->route('admin.employees.index')->with('success', __('keywords.employee.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        $current_month = Carbon::now()->month;
        $absences = Absence::where('employee_id', $employee->id)->whereMonth('created_at', $current_month)->get();
        $totalAbsences = $absences->count();

        return view('admin.employee.show', compact('employee', 'absences', 'totalAbsences'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        return view('admin.employee.edit', compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'phone' => ['required', 'regex:/^(\+201|01|00201|201)[0-2,5]{1}[0-9]{8}$/'],
            'address' => 'sometimes|nullable|string|max:255',
            'salary' => 'sometimes|required|integer',
        ]);

        $employee->update($request->all());

        return redirect()->route('admin.employees.index')->with('success', __('keywords.employee.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        try {
            $employee->delete();
            return redirect()->route('admin.employees.index')->with('success', __('keywords.employee.deleted'));
        } catch (\Throwable $th) {
            $employee->delete();
            return redirect()->route('admin.employees.index')->with('error', __('keywords.not_deleted'));
        }
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $employees = Employee::where('name', 'like', "%{$query}%")->get();

        return response()->json($employees);
    }
}
