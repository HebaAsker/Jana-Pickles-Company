<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    use HasFactory;
    protected $guard = ['id'];
    protected $dates = ['session_date'];

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}
