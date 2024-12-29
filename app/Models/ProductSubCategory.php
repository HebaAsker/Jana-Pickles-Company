<?php

namespace App\Models;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductSubCategory extends Model
{
    use HasFactory;

    protected $fillable = ['capacity', 'category_id'];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class,);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
