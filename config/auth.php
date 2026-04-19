<?php

return [

    'defaults' => [
        'guard' => 'station', // تم التغيير ليكون الافتراضي هو المحطة
        'passwords' => 'stations',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        'station' => [
            'driver' => 'session',
            'provider' => 'stations',
        ],
         'worker' => [
        'driver' => 'session',
        'provider' => 'workers',
    ],
        
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        'stations' => [
            'driver' => 'eloquent',
            'model' => App\Models\Station::class, // تأكدي أن المسار صحيح
        ],
           'workers' => [
        'driver' => 'eloquent',
        'model' => App\Models\Worker::class, // تأكدي أن موديل العامل موجود في هذا المسار
    ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
        'stations' => [
            'provider' => 'stations',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];