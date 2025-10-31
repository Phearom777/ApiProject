<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receipts extends Model
{
    protected $table = 'receipts';
    protected $fillable = [
        'invoice_id',
        'order_id',
        'amount',
        'currency',
        'payment_method',
        'exchange_rate',
        'issue_uid',
    ];
    
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    public function issue_by()
    {
        return $this->belongsTo(User::class,'issue_uid');
    }
}
