<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use Livewire\Component;

class CreateProductComponent extends Component
{
    public $categories;
    public $subcategories;
    public $products = [];
    public $category;
    public $sub_category_id;
    public $name;
    public $quantity;

    public $add_product;
    public $add_quantity;

    public function mount()
    {
        $this->categories = ProductCategory::all();
        $this->subcategories = ProductSubCategory::all();
    }

    public function updatedAddcategory()
    {
        $this->products = Product::where('category_id', $this->addcategory)->get();
    }

    public function updatedAddsubcategory()
    {
        $this->products = Product::where('category_id', $this->addcategory)
                                 ->where('sub_category_id', $this->sub_category_id)
                                 ->get();
    }

    public function save()
    {
        $this->validate([
            'category' => 'required|exists:product_categories,id',
            'sub_category_id' => 'required|exists:product_sub_categories,id',
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            Product::create([
                'category_id' => $this->category,
                'sub_category_id' => $this->sub_category_id, 
                'name' => $this->name,
                'quantity' => $this->quantity,
            ]);

            session()->flash('success', __('keywords.product.added'));
            return redirect()->to(route('admin.products.index'));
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

        session()->flash('success', __('keywords.product.added_quantity'));
        return redirect()->to(route('admin.products.index'));
    }

    public function render()
    {
        return view('livewire.create-product-component');
    }
}
