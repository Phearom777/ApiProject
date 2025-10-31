<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $table = 'products';
    protected $fillable = [
        'category_id',
        'name',
        'code',
        'qty',
        'price',
        'create_uid',
        'update_uid',
        
    ];
    public function category()
    {
        return $this->BelongsTo(Category::class);
    }
    public function create_by()
    {
        return $this->BelongsTo(User::class,'create_uid');
    }
    public function update_by()
    {
        return $this->BelongsTo(User::class,'update_uid');
    }
    public function order_items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
