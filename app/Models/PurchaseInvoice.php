<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseInvoice extends Model
{
    use HasFactory;
    protected $fillable = ['total_amount'];

    public function products()
    {
        return $this->hasMany(PurchaseInvoiceProduct::class);
    }
}
