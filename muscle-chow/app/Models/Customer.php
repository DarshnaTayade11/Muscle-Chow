<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class Customer extends Authenticatable
{
     use Notifiable;
    protected $guard = 'customer';
   protected $fillable = [
        'firstname',
        'lastname',
        'email',
        'password',
         'billing_address_line1',
            'billing_address_line2',
            'billing_city',
            'billing_region',
            'billing_postal_code',
            'billing_country',
            'billing_phone',
             'shipping_address_line1',
            'shipping_address_line2',
            'shipping_city',
            'shipping_region',
            'shipping_postal_code',
            'shipping_country',
            'shipping_phone',
            'shipping_lastname',
            'shipping_firstname'

    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}

