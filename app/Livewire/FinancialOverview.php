<?php

namespace App\Livewire;

use Carbon\Carbon;
use App\Models\Borrow;
use App\Models\Salary;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\Revenue;
use Livewire\Component;
use App\Models\SaleInvoice;
use App\Models\PurchaseInvoice;
use App\Models\ClinicInformation;

class FinancialOverview extends Component
{
    public $selectedDate;
    public $revenues;
    public $expenses;
    public $borrows;
    public $sellInvoices;
    public $salaries;
    public $totalRevenue = 0;
    public $totalExpenses = 0;
    public $balance = 0;
    public $all_balance = 0;
    public $start_balance = 0;

    public function mount()
    {
        // Fetch starting balance once when component initializes
        $this->start_balance = ClinicInformation::first()->starting_balance ?? 0;
        $date = Carbon::now();

        // Load today's revenues and expenses
        $this->loadFinancialData($date);
    }

    public function updatedSelectedDate()
    {
        $date = Carbon::parse($this->selectedDate);

        // Load revenues and expenses for selected date
        $this->loadFinancialData($date);
    }

    public function loadFinancialData($date)
{
    // Fetching the payments (revenues)
    $this->revenues = Revenue::whereDate('created_at', $date)->get();

    // Fetching the expenses
    $this->expenses = Expense::whereDate('created_at', $date)->get();

    // Fetching the sell invoices
    $this->sellInvoices = SaleInvoice::whereDate('created_at', $date)->get();

    // Fetching the salaries
    $this->salaries = Salary::whereDate('week', $date)->get();

    // Fetching the borrows
    $this->borrows = Borrow::whereDate('created_at', $date)->get();

    // Calculating totals
    $this->totalRevenue = $this->revenues->sum('price') + $this->sellInvoices->sum('total_amount');
    $this->totalExpenses = $this->expenses->sum('price') + $this->salaries->sum('amount') + $this->borrows->sum('amount');
    $this->balance = $this->totalRevenue - $this->totalExpenses;
}

    public function render()
    {
        // Get the total revenues and expenses across all time
        $totalRevenues = Revenue::sum('price') + SaleInvoice::sum('total_amount');
        $totalExpenses = Expense::sum('price') +  Salary::sum('amount');

        // Calculate the cumulative balance with the starting balance
        $this->all_balance = $totalRevenues + $this->start_balance - $totalExpenses;

        return view('livewire.financial-overview', [
            'totalRevenues' => $totalRevenues,
            'totalExpenses' => $totalExpenses,
            'all_balance' => $this->all_balance,
        ]);
    }
}
