<?php
namespace App\Http\Controllers;

use App\Models\Salary;
use App\Models\Employee;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $salaries = Salary::with('employee')->paginate(10);
        return view('admin.salaries.index', compact('salaries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $employees = Employee::all();
        return view('admin.salaries.create', compact('employees'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'amount' => 'required|integer',
            'week' => 'required|string|max:255',
        ]);

        Salary::create($request->all());

        return redirect()->route('admin.salaries.index')->with('success', __('keywords.salary.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Salary $salary)
    {
        return view('admin.salaries.show', compact('salary'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Salary $salary)
    {
        // Get all employees to pass to the view
        $employees = Employee::all();
        return view('admin.salaries.edit', compact('salary', 'employees'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Salary $salary)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id', // Ensure the selected employee exists
            'amount' => 'sometimes|required|integer',
            'week' => 'sometimes|required|string|max:255',
        ]);

        // Update salary with the request data
        $salary->update($request->all());

        return redirect()->route('admin.salaries.index')->with('success', __('keywords.salary.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Salary $salary)
    {
        try {
            $salary->delete();
            return redirect()->route('admin.salaries.index')->with('success', __('keywords.salary.deleted'));
        } catch (\Throwable $th) {
            $salary->delete();
            return redirect()->route('admin.salaries.index')->with('error', __('keywords.not_deleted'));
        }
    }

    public function search(Request $request)
    {
        $date = $request->input('date');
        $salaries = Salary::whereDate('week', $date)->with('employee')->get();

        return response()->json($salaries);
    }
}
