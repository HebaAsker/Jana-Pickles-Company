<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Borrow;
use App\Models\Employee;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowController extends Controller
{
    public function index()
    {
        $current_month = Carbon::now()->month;
        $borrows = Employee::with([
            'borrows' => function ($query) {
                $query->select('id', 'employee_id', 'type', 'amount', 'created_at');
            },
        ])
        ->withSum(['borrows as total_borrows' => function ($query) {
            $query->select(DB::raw('SUM(CASE WHEN type = 1 THEN amount WHEN type = 0 THEN -amount ELSE 0 END)'));
        }], 'amount')->paginate(10);
        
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

    public function return_borrow_show()
    {
        $employees = Employee::all();
        return view('admin.borrow.return', get_defined_vars());
    }



    public function return_borrow(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'amount' => 'required|numeric',
        ]);
        $borrow = Borrow::where('employee_id', $request->employee_id)->where('type', 1)->sum('amount');
        if ($borrow > 0) {
            if($request->amount <= $borrow)
            {
                Borrow::create([
                    'employee_id'=>$request->employee_id,
                    'amount'=>$request->amount,
                    'type'=>0,
                ]);
            }
            else
            {
                return redirect()->route('admin.borrows.index')->with('error', "لا يمكن رد قيمة اكبر من كل سلف الموظف");
            }
            return redirect()->route('admin.borrows.index')->with('success', 'تم رد سلفة');
        } else {
            return redirect()->route('admin.borrows.index')->with('error', 'لا يوجد سلف للموظف');
        }
    }
}
