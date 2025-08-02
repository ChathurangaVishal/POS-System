<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $primaryKey = 'item_id';

    protected $fillable = [
        'item_id', 'name', 'image', 'discount', 'stock_no', 'description', 'quantity', 'brand',
        'sales_price', 'buy_price', 'status', 'category_id', 'supplier_id', 'minimum_quantity'
    ];

    // protected $fillable = ['name', 'image', 'brand', 'supplier_id', 'quantity', 'sales_price', 'buy_price', 'discount', 'status', 'description', 'category_id'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function barcodes()
    {
        return $this->hasMany(Barcode::class, 'item_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'item_id');
    }
}
