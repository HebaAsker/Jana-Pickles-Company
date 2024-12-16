<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\SaleInvoice;
use App\Models\SaleInvoiceProduct;
use Livewire\Component;

class AllSalesInvoicesComponent extends Component
{
    public $invoices = [];
    public $showProductsForInvoiceId = null;

    public function mount()
    {
        $this->loadInvoices();
    }

    public function loadInvoices()
    {
        $this->invoices = SaleInvoice::with('products')->get();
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
            $this->loadInvoices();
        }
    }
    public function toggleProducts($invoiceId)
    {
        if ($this->showProductsForInvoiceId === $invoiceId) {
            $this->showProductsForInvoiceId = null; // إغلاق المنتجات إذا كانت مفتوحة
        } else {
            $this->showProductsForInvoiceId = $invoiceId; // فتح المنتجات
        }
    }
    public function render()
    {
        return view('livewire.all-sales-invoices-component');
    }
}
