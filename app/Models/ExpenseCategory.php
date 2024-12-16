<?php

namespace App\Models;

use App\Models\Expense;
use App\Models\ExpenseService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExpenseCategory extends Model
{
    use HasFactory;

    protected $table = 'expense_categories';
    protected $guarded = ['id'];

    public function expenseServices()
    {
        return $this->hasMany(ExpenseService::class, 'category_id', 'id');
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class, 'category_id', 'id');
    }
}
