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
        $this->start_balance = ClinicInformation::first()->starting_balance ?? 0;
        $date = Carbon::now();
        $this->loadFinancialData($date);
    }

    public function updatedSelectedDate()
    {
        $date = Carbon::parse($this->selectedDate);
        $this->loadFinancialData($date);
    }

    public function loadFinancialData($date)
    {
        $this->revenues = Payment::whereDate('created_at', $date)->get();
        $this->expenses = Expense::whereDate('created_at', $date)->get();
        $this->sellInvoices = SaleInvoice::whereDate('created_at', $date)->get();
        $this->salaries = Salary::whereDate('week', $date)->get();

        $this->totalRevenue = $this->revenues->sum('price') + $this->sellInvoices->sum('total_amount');
        $this->totalExpenses = $this->expenses->sum('price') + $this->salaries->sum('amount');
        $this->balance = $this->totalRevenue - $this->totalExpenses;
    }

    public function render()
    {
        $totalRevenues = Payment::sum('price') + SaleInvoice::sum('total_amount');
        $totalExpenses = Expense::sum('price') + Salary::sum('amount');

        $this->all_balance = $totalRevenues + $this->start_balance - $totalExpenses;

        return view('livewire.financial-overview', [
            'totalRevenues' => $totalRevenues,
            'totalExpenses' => $totalExpenses,
            'all_balance' => $this->all_balance,
        ]);
    }
}
