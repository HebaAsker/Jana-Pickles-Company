<?php
namespace App\Livewire;

use App\Models\Revenue;
use Livewire\Component;
use Livewire\WithPagination;

class FilterationRevComponent extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $month;
    public $year;
    public $arabic_months = [];
    public $total_prices;

    public function mount()
    {
        $this->arabic_months = [
            1 => 'يناير',
            2 => 'فبراير',
            3 => 'مارس',
            4 => 'أبريل',
            5 => 'مايو',
            6 => 'يونيو',
            7 => 'يوليو',
            8 => 'أغسطس',
            9 => 'سبتمبر',
            10 => 'أكتوبر',
            11 => 'نوفمبر',
            12 => 'ديسمبر',
        ];
    }

    public function render()
    {
        $query = Revenue::query();
        $this->total_prices = 0;
        if ($this->year) {
            $query->whereYear('created_at', $this->year);
            $this->total_prices = $query->sum('price');
        }
        if ($this->month) {
            $query->whereMonth('created_at', $this->month);
            $this->total_prices = $query->sum('price');
        }
        if(!$this->month&&!$this->year){
            $this->total_prices = Revenue::all()->sum('price');
        }
        $expenses = $query->paginate(10);

        return view('livewire.filteration-revenues-component', [
            'data' => $expenses,
        ]);
    }
}
