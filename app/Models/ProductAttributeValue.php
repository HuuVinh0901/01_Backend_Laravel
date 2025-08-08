<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductAttributeValue extends Model
{
    protected $fillable = ['product_id', 'attribute_id', 'value'];
    public $incrementing = false; // Bảng không có cột id auto-increment

    protected $primaryKey = null;
    public function attribute()
    {
        return $this->belongsTo(Attributes::class, 'attribute_id');
    }
}
