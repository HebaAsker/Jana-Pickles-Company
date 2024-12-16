<?php

namespace App\Livewire;

use App\Models\ExpenseCategory;
use App\Models\ExpenseService;
use Livewire\Component;

class UpdateExpenseComponent extends Component
{
    public $expense;
    public $expense_categories;
    public $selectedCategory;

    public function mount($expense)
    {
        $this->expense = $expense;
        $this->selectedCategory = $expense->category->id;
        $this->expense_categories = ExpenseCategory::all();
    }

    public function render()
    {
        return view('livewire.update-expense-component', get_defined_vars());
    }
}
