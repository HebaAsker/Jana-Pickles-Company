<?php

namespace App\Http\Controllers;

use App\Models\SaleInvoice;
use Illuminate\Http\Request;
use App\Models\PurchaseInvoice;
use App\Models\ClinicInformation;

class InvoiceController extends Controller
{
    public function sellpage()
    {
        return view('admin.sell-invoices.sell');
    }
    public function buypage()
    {
        return view('admin.purchase-invoices.buy');
    }

    public function showPurchaseInvoices()
    {

        return view('admin.purchase-invoices.index');
    }

    public function showPurchaseInvoiceProducts($id)
    {
        $invoice = PurchaseInvoice::with('products')->findOrFail($id);

        return view('admin.purchase-invoices.show', compact('invoice'));
    }
     public function showSellInvoices()
    {
        return view('admin.sell-invoices.index');
    }

    public function showSellInvoiceProducts($id)
    {
        $invoice = SaleInvoice::with('products')->findOrFail($id);
        return view('admin.sell-invoices.show', compact('invoice'));
    }
    public function print_invoice($id)
    {
        $invoice = SaleInvoice::where('id', $id)->with('products')->first();
        $clinicInformation = ClinicInformation::first();

        return view('cashier.invoicements.print', compact('invoice','clinicInformation'));

    }
}
