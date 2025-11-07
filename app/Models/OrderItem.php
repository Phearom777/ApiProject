<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $table = 'orders';
    protected $fillable = [
        'order_id',
        'product_id',
        'qty',
        'price',
    ];
    public function order()
    {
        return $this->belongsTo(Orders::class);
    }
     public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
}
