<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductCategory;
use Livewire\Component;

class CreateProductComponent extends Component
{
    public $categories;
    public $products;
    public $category;
    public $addcategory;
    public $name;
    public $quantity;

    public $add_product;
    public $add_quantity;

    public function mount()
    {
        $this->categories = ProductCategory::all();
        $this->products = [];
    }
    public function updatedAddcategory()
    {
        $this->products = [];
        if ($this->addcategory) {
            $this->products = Product::where('category_id', $this->addcategory)->get();
        }
    }

    public function save()
    {
        $this->validate([
            'category' => 'required|exists:product_categories,id',
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            Product::create([
                'category_id' => $this->category,
                'name' => $this->name,
                'quantity' => $this->quantity,
            ]);

            return redirect()->to(route('admin.products.index'));

            session()->flash('success', __('keywords.product.added'));
        } catch (\Exception $e) {
            session()->flash('error', __('An error occurred while processing the product.'));
        }
    }

    public function addQuantity()
    {
        $this->validate([
            'add_product' => 'required|exists:products,id',
            'add_quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($this->add_product);
        $product->quantity += $this->add_quantity;
        $product->save();

        return redirect()->to(route('admin.products.index'));

        session()->flash('success', __('keywords.product.added_quantity'));
    }

    public function render()
    {
        return view('livewire.create-product-component');
    }
}
