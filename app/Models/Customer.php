<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
//use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#t06 - This is Customer Model
class Customer extends Authenticatable
{
    use Notifiable;

    protected $primaryKey = 'customer_id';

    protected $guard = 'customer';

    protected $fillable = [
        'name', 'image','mobile_number', 'email', 'password', 'photo', 'point'
    ];

      protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'point' => 'integer', //# t-8.2 Cast point to integer for calculations
    ];

    public function address()
    {
        return $this->hasOne(CustomerAddress::class, 'customer_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'customer_id');
    }

}
