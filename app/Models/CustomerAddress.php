<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerAddress extends Model
{
     protected $primaryKey = 'address_id';

    protected $fillable = [
        'customer_id', 'address_line_1',  'address_line_2', 'address_line_3', 'city', 'postal_code'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
