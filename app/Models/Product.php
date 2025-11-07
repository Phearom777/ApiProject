<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $fillable = [
        'name',
        'stock',
        'regular_price',
        'sale_price',
        'thumbnail',
        'description',
        'views',
        'status',
        'user_id',
        'cate_id',
        'size',
        'color'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Categories::class,'cate_id');
    }
    public function orderItems()
    {
        return $this->hasMany(Product::class, 'product_id', 'id');
    }

  
}
