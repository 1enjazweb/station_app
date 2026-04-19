<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sale extends Model
{
    use HasFactory;

    // تحديد الحقول المسموح بتعبئتها (Mass Assignment)
    protected $fillable = [
        'station_id',
        'transaction_type',
        'fuel_type',
        'amount',
        'payment_method',
        'receipt_image',
        'customer_id',
    ];

    /**
     * علاقة العملية بالمحطة
     */
    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    /**
     * علاقة العملية بالزبون (في حالة الدين فقط)
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}