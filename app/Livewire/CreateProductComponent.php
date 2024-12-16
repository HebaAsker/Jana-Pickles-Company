<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Validation\Rule;
use Livewire\Component;

class CreateProductComponent extends Component
{
    public $categories;
    public $products;
    public $category;
    public $name;
    public $newProductName;
    public $quantity;
    public $addNewProduct = false;

    public function mount()
    {
        $this->categories = ProductCategory::all();
        $this->products = Product::all();
    }

    public function save()
    {
        $this->validate([
            'category' => 'required|exists:product_categories,id',
            'quantity' => 'required|integer|min:1',
        ]);

        if ($this->addNewProduct) {
            $this->validate([
                'newProductName' => 'required|string|max:255|unique:products,name',
            ]);

            $productName = $this->newProductName;
        } else {
            $this->validate([
                'name' => 'required|string|max:255',
            ]);

            $productName = $this->name;
        }

        try {
            $existingProduct = Product::where('name', $productName)
                ->where('category_id', $this->category)
                ->first();

            if ($existingProduct) {
                $existingProduct->update([
                    'quantity' => $existingProduct->quantity + $this->quantity,
                ]);

                $this->dispatch('notify', [
                    'type' => 'success',
                    'message' => __('keywords.product.updated'),
                ]);
            } else {
                Product::create([
                    'category_id' => $this->category,
                    'name' => $productName,
                    'quantity' => $this->quantity,
                ]);

                $this->dispatch('notify', [
                    'type' => 'success',
                    'message' => __('keywords.product.added'),
                ]);
            }

            return redirect()->route('admin.products.index');
        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('An error occurred while processing the product.'),
            ]);
        }
    }


    public function render()
    {
        return view('livewire.create-product-component');
    }
}
