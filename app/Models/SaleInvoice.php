<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleInvoice extends Model
{
    use HasFactory;
    protected $fillable = ['client_id', 'total_amount','company_name'];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'sale_invoice_products')
        ->withPivot(['quantity', 'price']);
    }

    public function client()
    {
        return $this->hasOne(Client::class, 'id', 'client_id');
    }
}
