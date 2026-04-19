<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employer extends Model
{
    use HasFactory;
       protected $fillable = [
        'name',
        'phone_number',
        'password',
        'station_id', // حقل الربط بجدول المحطات
    ];

    public function station()
    {
        return $this->belongsTo(Station::class);
    }
    // ...
}
