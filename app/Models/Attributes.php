<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attributes extends Model
{
    protected $fillable = ['category_id', 'attribute_name', 'data_type'];
    public function category()
    {
        return $this->belongsTo(Categories::class, 'category_id');
    }
}
