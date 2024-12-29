<?php

namespace App\Models;

use App\Models\ProductCategory;
use App\Models\PurchaseInvoiceProduct;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'quantity', 'status', 'category_id','sub_category_id'];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'category_id', 'id');
    }
    public function subcategory()
    {
        return $this->belongsTo(ProductSubCategory::class, 'sub_category_id', 'id');
    }

    public function saleInvoiceProducts()
    {
        return $this->belongsToMany(SaleInvoice::class, 'sale_invoice_products')
        ->withPivot(['quantity', 'price']);
    }
    public function purchaseInvoiceProducts()
    {
        return $this->hasMany(PurchaseInvoiceProduct::class);
    }
}
