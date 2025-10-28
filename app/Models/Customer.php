<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['name', 'phone', 'email', 'address', 'due'];

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
    
    public function getDueAttribute()
    {
        return $this->sales->sum('total_amount') - $this->sales->sum('paid');
    }
}
