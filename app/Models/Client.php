<?php

namespace App\Models;

use App\Models\Client_profile;
use App\Models\Payment;
use App\Models\Report;
use App\Models\Session;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
    public function profiles(){
        return $this->hasmany(Client_profile::class);
    }
    public function sessions(){
        return $this->hasmany(Session::class);
    }
}
