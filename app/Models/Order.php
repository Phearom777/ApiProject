<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';
    protected $fillable = [
        'customer_id',
        'payment_status_id',
        'discount',
        'discount_type',
        'tax',
        'tax_amount',
        'total_amount',
        'paid_amount',
        'due_amount',
        'status',
        'order_date',
        'payment_method'
    ];
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    // public function items(){
    //     return $this->hasMany(OrderItem::class);
    // }
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }
    public function receipt()
    {
        return $this->hasMany(Receipts::class);
    }
}
