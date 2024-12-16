<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function Category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
