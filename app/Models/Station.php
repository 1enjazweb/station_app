<?php

namespace App\Models;

// تأكدي من استيراد هذا المسار تحديداً
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Station extends Authenticatable // تأكدي أنه extends Authenticatable وليس Model
{
    use Notifiable;

    protected $fillable = [
        'name',
        'owner_name',
        'phone_number',
        'password',
        'is_activated', 'activation_code', 'trial_ends_at',
    ];

    protected $hidden = [
        'password',
    ];
    public function checkActivationCode($code)
{
    // 1. حساب مجموع أرقام الهاتف (مثلاً: 061234 -> 0+6+1+2+3+4 = 16)
    $digits = str_split(preg_replace('/[^0-9]/', '', $this->phone_number));
    $sumPhone = array_sum($digits);

    // 2. تطبيق المعادلة
    $calculatedValue = ($sumPhone ** 2) * 3;
    $expectedCode = $calculatedValue . "_maha0" . $this->id;

    return $code === $expectedCode;
}
}