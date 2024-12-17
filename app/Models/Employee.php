<?php

namespace App\Models;

use App\Models\Absence;
use App\Models\Vacation;
use App\Models\ExpenseService;
use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;

    protected $table = 'employees';

    protected $fillable = ['name','salary','address','phone'];


    public function salaries()
    {
        return $this->hasMany(Salary::class, 'employee_id', 'id');
    }

    public function absences()
    {
        return $this->hasMany(Absence::class, 'employee_id', 'id');
    }

    public function vacations()
    {
        return $this->hasMany(Vacation::class, 'employee_id', 'id');
    }

    public function expencesCategory()
    {
        return $this->belongsTo(ExpenseCategory::class, 'category_id', 'id');
    }

}
