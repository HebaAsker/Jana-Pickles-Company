<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Client;
use App\Models\Service;
use Livewire\Component;

class PaymentComponent extends Component
{
    public $clients;
    public $categories;
    public $services;
    public $price;
    public $selectedCategory = null;
    public $selectedService = null;

    public function mount()
    {
        $this->clients = Client::all();
        $this->categories = Category::all();
    }

    // This method will be triggered when the category is updated
    public function updatedSelectedCategory($categoryId)
    {
        $this->services = Service::where('category_id', $categoryId)->get();
    }
    public function updatedselectedService($serviceId)
    {
        $this->price = Service::where('id', $serviceId)->first()->price;
    }

    public function render()
    {
        return view('livewire.payment-component', get_defined_vars());
    }
}
