<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    protected $table = 'categories';
    protected $fillable = ['category_name'];
    public function products()
    {
        return $this->hasMany(Product::class, 'cate_id', 'id');
    }
}
