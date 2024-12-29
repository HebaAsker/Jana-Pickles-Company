<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use Livewire\Component;

class CreateProductComponent extends Component
{
    // add new product form
    public $categories= [];
    public $subcategories = [];
    public $category;
    public $subcategory;
    public $name;
    public $quantity;
    // add new product form
    // ----------------------
    // add quantity form
    public $addCategory;
    public $addSubcategory;
    public $addProduct;
    public $add_quantity;
    public $products = [];

    public function mount()
    {
        $this->categories = ProductCategory::all();
    }
    public function updatedCategory(){
        $this->subcategories = ProductSubCategory::where('category_id',$this->category)->get();
    }


    public function save()
    {
        $this->validate([
            'category' => 'required|exists:product_categories,id',
            'subcategory' => 'required|exists:product_sub_categories,id',
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            Product::create([
                'category_id' => $this->category,
                'sub_category_id' => $this->subcategory, 
                'name' => $this->name,
                'quantity' => $this->quantity,
            ]);
            session()->flash('success', __('keywords.product.added'));
            return redirect()->to(route('admin.products.index'));
        } catch (\Exception $e) {
            session()->flash('error', __('An error occurred while processing the product.'));
        }
    }



    public function updatedAddCategory()
    {


        $this->subcategories = ProductSubCategory::where('category_id', $this->addCategory)->get();
    }

    public function updatedAddSubcategory()
    {
        $this->products = Product::where('category_id', $this->addCategory)
                                 ->where('sub_category_id', $this->addSubcategory)
                                 ->get();
    }
    public function addQuantity()
    {
        $this->validate([
            'addProduct' => 'required|exists:products,id',
            'add_quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($this->addProduct);
        $product->quantity += $this->add_quantity;
        $product->save();

        session()->flash('success', 'تم اضافة الكمية بنجاح');
        return redirect()->to(route('admin.products.index'));
    }

    public function render()
    {
        return view('livewire.create-product-component');
    }
}
