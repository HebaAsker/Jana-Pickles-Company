<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseInvoiceProduct extends Model
{
    use HasFactory;
    protected $fillable = ['purchase_invoice_id', 'product_id', 'quantity', 'price'];

    public function invoice()
    {
        return $this->belongsTo(PurchaseInvoice::class);
    }
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
