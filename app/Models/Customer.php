<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
    protected $fillable = ['station_id', 'name', 'phone', 'car_number'];
    public function balance() 
{
    $totalDebt = \App\Models\Sale::where('customer_id', $this->id)
                    ->where('transaction_type', 'debt')
                    ->sum('amount');

    $totalPaid = \App\Models\DebtPayment::where('customer_id', $this->id)
                    ->sum('amount_paid');

    return $totalDebt - $totalPaid;
}
}
