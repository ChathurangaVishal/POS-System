<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $primaryKey = ['order_id', 'item_id'];

    protected $fillable = [
        'order_id',
        'item_id',
        'quantity',
        'unit_price',
        'total_price',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id', 'item_id');
    }
}
