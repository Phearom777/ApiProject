<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $tablee = 'invoices';
    protected $fillable = [
        'code',
        'customer_id',
        'order_id',
        'total_amount',
        'paid_amount',
        'payment_status_id',
        'issue_uid',
    ];
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    public function issue_by()
    {
        return $this->belongsTo(User::class, 'issue_uid');
    }
    public function receipt()
    {
        return $this->belongsTo(Receipts::class);
    }
}
