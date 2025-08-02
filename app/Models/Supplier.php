<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
//use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#t06 - This is Supplier Model
class Supplier extends Authenticatable
{
    use Notifiable;

    protected $guard = 'supplier';

    protected $primaryKey = 'supplier_id';

    protected $fillable = ['name', 'email', 'mobile_number', 'password', 'image', 'company','auth'];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
