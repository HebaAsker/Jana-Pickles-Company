<?php

namespace App\Livewire;

use App\Models\ExpenseCategory;
use App\Models\ExpenseService;
use Livewire\Component;

class UpdateRevenueComponent extends Component
{
    public $revenue;
    public $expense_categories;
    public $selectedCategory;
    public $categories;

    public function mount($revenue)
    {
        $this->revenue = $revenue;
        $this->categories = ExpenseCategory::all();
        $this->selectedCategory = $revenue->category->id;
        $this->expense_categories = ExpenseCategory::all();
    }

    public function render()
    {
        return view('livewire.update-revenue-component', get_defined_vars());
    }
}
