<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleInvoice extends Model
{
    use HasFactory;
    protected $fillable = ['client_id', 'total_amount'];





    public function products()
    {
        return $this->hasMany(SaleInvoiceProduct::class);
    }

    public function client()
    {
        return $this->hasOne(Client::class, 'id', 'client_id');
    }
}
