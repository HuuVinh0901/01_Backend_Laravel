<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    //Ghi nhận việc xóa sản phẩm
    use SoftDeletes;
    protected $fillable = ['category_id', 'product_name', 'image', 'price', 'quantity', 'description'];

    public function category()
    {
        return $this->belongsTo(Categories::class, 'category_id');
    }

    public function attributeValues()
    {
        return $this->hasMany(ProductAttributeValue::class, 'product_id');
    }
}
