<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    protected $table = 'orders';
    protected $fillable = [
        'user_id',
        'total',
        'status',
        'order_date',
        'shipping_address',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'id');
    }
     protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->order_date)) {
                $order->order_date = now()->toDateString(); // sets only YYYY-MM-DD
            }
        });
    }


}
