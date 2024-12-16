<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client_profile extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    /**
     * Get the client that owns the client_profile
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */

    public function client(): BelongsTo
    {
        return $this->belongsTo(client::class);
    }
}
