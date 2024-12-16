<?php

namespace App\Livewire;

use App\Models\ClinicInformation;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\PurchaseInvoice;
use App\Models\Salary;
use App\Models\SaleInvoice;
use Carbon\Carbon;
use Livewire\Component;

class FinancialOverview extends Component
{
    public $selectedDate;
    public $revenues = [];
    public $expenses = [];
    public $purchaseInvoices = [];
    public $sellInvoices = [];
    public $salaries = [];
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
        $this->revenues = Payment::whereDate('created_at', $date)->get();

        // Fetching the expenses
        $this->expenses = Expense::whereDate('created_at', $date)->get();

        // Fetching the purchase invoices
        $this->purchaseInvoices = PurchaseInvoice::whereDate('created_at', $date)->get();

        // Fetching the sell invoices
        $this->sellInvoices = SaleInvoice::whereDate('created_at', $date)->get();

        // Fetching the sell invoices
        $this->salaries = Salary::whereDate('month', $date)->get();

        // Calculating totals
        $this->totalRevenue = $this->revenues->sum('price') + $this->sellInvoices->sum('total_amount');
        $this->totalExpenses = $this->expenses->sum('price') + $this->purchaseInvoices->sum('total_amount') + $this->salaries->sum('amount');
        $this->balance = $this->totalRevenue - $this->totalExpenses;
    }

    public function render()
    {
        // Get the total revenues and expenses across all time
        $totalRevenues = Payment::sum('price') + SaleInvoice::sum('total_amount');
        $totalExpenses = Expense::sum('price') + PurchaseInvoice::sum('total_amount') + Salary::sum('amount');

        // Calculate the cumulative balance with the starting balance
        $this->all_balance = $totalRevenues + $this->start_balance - $totalExpenses;

        return view('livewire.financial-overview', [
            'totalRevenues' => $totalRevenues,
            'totalExpenses' => $totalExpenses,
            'all_balance' => $this->all_balance,
        ]);
    }
}
