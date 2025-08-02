<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barcode extends Model
{
    protected $primaryKey = 'barcode_id';


    protected $fillable = [
    'item_id',
    'name',
    'brand',
    'price',
    'description',
    'code',
];


    public function item(){
        return $this->belongsTo(Item::class, 'item_id');
    }
}
