<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Client;
use App\Models\Service;
use Livewire\Component;

class UpdatePaymentComponent extends Component
{
    public $payment;
    public $selectedCategory;
    public $selectedService;
    public $categories;
    public $clients;
    public $services;
    public $price;

    public function mount($payment)
    {
        $this->payment = $payment;
        $this->selectedCategory = $this->payment->category->id;
        $this->selectedService = $this->payment->service->id;
        $this->categories = Category::all();
        $this->services = Service::where('category_id', $this->payment->category->id)->get();
        $this->clients = Client::all();
        $this->price = $payment->price;
    }

    public function updatedSelectedCategory()
    {
        $this->services = Service::where('category_id', $this->selectedCategory)->get();
    }
    public function updatedSelectedService()
    {
        $data = Service::where('id', $this->selectedService)->first();
        $this->price = $data->price;
    }
    public function render()
    {
        return view('livewire.update-payment-component');
    }
}
