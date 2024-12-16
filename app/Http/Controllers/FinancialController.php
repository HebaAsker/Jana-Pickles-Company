<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FinancialController extends Controller
{
    // protected $financialService;

    // public function __construct(FinancialService $financialService)
    // {
    //     $this->financialService = $financialService;
    // }
    public function index()
    {
        return view('admin.Reports.DayReport.DayReport');
    }
}
