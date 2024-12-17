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
        if ($invoice) {
            foreach ($invoice->products as $invoice_product) {
                $originalProduct = $invoice_product->product;

                if ($originalProduct) {
                    $originalProduct->quantity += $invoice_product->quantity;
                    $originalProduct->save();
                }
            }

            foreach ($invoice->products as $product) {
                $invoiceProduct = SaleInvoiceProduct::where('sale_invoice_id', $invoice->id)
                    ->where('id', $product->id)
                    ->first();
                if ($invoiceProduct) {
                    $invoiceProduct->delete();
                }
            }

            $invoice->delete();
            $this->loadInvoices(); // Reload invoices after deletion
        }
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
