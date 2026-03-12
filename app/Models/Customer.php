<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'points'
    ];


    public function pointTransactions()
    {
        return $this->hasMany(PointTransaction::class);
    }

    
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
    public function sales()
{
    return $this->hasMany(Sale::class);
}
}