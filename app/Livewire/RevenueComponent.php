<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Employee;
use App\Models\ExpenseService;
use App\Models\ExpenseCategory;

class RevenueComponent extends Component
{
    public $categories;
    public $employees;
    public $selectedCategory = null;

    public function mount()
    {
        $this->categories = ExpenseCategory::all();
        $this->employees = Employee::all();
    }

    public function updatedCategory()
    {
        $this->employees = [];
        $this->employees = Employee::where('category_id',$this->expencesCategory)->get();

    }

    public function render()
    {
        return view('livewire.revenue-component', get_defined_vars());
    }
}
