<?php

namespace App\Livewire;

use App\Models\SaleInvoice;
use App\Models\SaleInvoiceProduct;
use Livewire\Component;
use Livewire\WithPagination;

class AllSalesInvoicesComponent extends Component
{
    use WithPagination; // Enable pagination

    public $showProductsForInvoiceId = null;

    protected $paginationTheme = 'bootstrap'; // Optional: Set Bootstrap pagination theme

    public function mount()
    {
        // No need to load invoices here; handled by pagination
    }

    public function removeInvoice($id)
    {
        $invoice = SaleInvoice::with('products')->find($id);
    
        if (!$invoice) {
            return; 
        }
    
        $invoice->products->each(function ($invoiceProduct) {
            $invoiceProduct->increment('quantity', $invoiceProduct->pivot->quantity);
        });
    
        // Delete associated products from the pivot table
        $invoice->products()->detach();
    
        // Delete the invoice itself
        $invoice->delete();
    }

    public function toggleProducts($invoiceId)
    {
        if ($this->showProductsForInvoiceId === $invoiceId) {
            $this->showProductsForInvoiceId = null; // Close products if open
        } else {
            $this->showProductsForInvoiceId = $invoiceId; // Open products
        }
    }

    public function render()
    {
        // Use pagination with the SaleInvoice model
        $invoices = SaleInvoice::with('products')->paginate(10);
        return view('livewire.all-sales-invoices-component', [
            'invoices' => $invoices // Pass paginated invoices to the view
        ]);
    }
}
