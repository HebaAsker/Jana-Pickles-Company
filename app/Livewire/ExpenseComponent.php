<?php

namespace App\Livewire;

use App\Models\ExpenseCategory;
use App\Models\ExpenseService;
use Livewire\Component;

class ExpenseComponent extends Component
{
    public $categories;
    public $services;
    public $selectedCategory = null;

    public function mount()
    {
        $this->categories = ExpenseCategory::all();
    }
    public function render()
    {
        return view('livewire.expense-component', get_defined_vars());
    }
}
