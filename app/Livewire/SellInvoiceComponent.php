<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Client;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\SaleInvoice;
use App\Models\SaleInvoiceProduct;
use Livewire\Component;

class SellInvoiceComponent extends Component
{
    public $customerNames;
    public $customerName;
    public $category;
    public $product;
    public $actule_quantity;
    public $quantity;
    public $price;
    public $addedProducts = [];
    public $categories = [];
    public $subCategories = [];
    public $products = [];
    public $editIndex = null;
    public $button_config = null;
    public $invoiceId = null;

    public function mount()
    {
        $this->button_config = __('keywords.add_product');
        $this->customerNames = Client::all();
        $this->categories = ProductCategory::all();
        $this->products = [];
    }
    public function updatedCategory()
    {
        $this->products = [];
        $this->products = Product::where('category_id',$this->category)->get();

    }

    public function updatedProduct($value)
    {
        $product = Product::find($value);
        $this->actule_quantity = $product->quantity;

        foreach ($this->addedProducts as $x) {
            if ($x['name'] == $product->name) {
                $this->actule_quantity -= $x['quantity'];
            }
        }
    }

    public function addProduct()
    {
        if ($this->product) {
            $product = Product::find($this->product);

            if ($this->quantity > $this->actule_quantity || $this->quantity == '0') {
                session()->flash('error', __('keywords.quantity_not_available'));
                return;
            }

            if ($this->editIndex !== null) {
                // Edit existing product
                $this->addedProducts[$this->editIndex] = [
                    'id' => $this->product,
                    'name' => $product->name,
                    'price' => $this->price,
                    'quantity' => $this->quantity,
                    'total' => $this->price * $this->quantity,
                ];
                $this->editIndex = null; // reset index after edit
            } else {
                // Add new product
                $this->addedProducts[] = [
                    'id' => $this->product,
                    'name' => $product->name,
                    'price' => $this->price,
                    'quantity' => $this->quantity,
                    'total' => $this->price * $this->quantity,
                ];
            }

            $this->reset(['product', 'quantity', 'price']);
        }
    }

    public function editProduct($index)
    {
        $product = $this->addedProducts[$index];

        $this->product = $product['id'];
        $this->quantity = $product['quantity'];
        $this->price = $product['price'];
        $this->editIndex = $index; // keep index for the product being edited
        $this->button_config = __('keywords.edit_product');
    }

    public function removeProduct($index)
    {
        unset($this->addedProducts[$index]);
        $this->addedProducts = array_values($this->addedProducts); // reindex array
    }

    public function saveInvoice($is_print=false)
    {

        $this->validate([
            'customerName' => 'required|exists:clients,id',
        ]);

        $totalAmount = array_reduce($this->addedProducts, function ($carry, $product) {
            return $carry + ($product['price'] * $product['quantity']);
        }, 0);

        // Save the invoice
        $invoice = SaleInvoice::create([
            'client_id' => $this->customerName,
            'total_amount' => $totalAmount,
        ]);
        
        // Save the products
        foreach ($this->addedProducts as $product) {
            SaleInvoiceProduct::create([
                'sale_invoice_id' => $invoice->id,
                'product_id' => $product['id'],
                'quantity' => $product['quantity'],
                'price' => $product['price'],
            ]);
            // $productModel = Product::where('id', $product['id'])->first();

            // if ($productModel) {
            //     $productModel->quantity -= $product['quantity'];
            //     $productModel->save();
            // }
        }

        $this->reset(['addedProducts', 'customerName']);
        $this->invoiceId = $invoice->id;
        if($is_print==false){
        
            $this->dispatch('print', ['type' => 'success', 'message' =>($invoice->id)]);
        }
        $this->dispatch('notify', ['type' => 'success', 'message' => __('keywords.invoice_saved')]);

        //return redirect()->to(route('admin.invoices.sell.index'));

    }

    public function render()
    {
        return view('livewire.sell-invoice-component');
    }
}
