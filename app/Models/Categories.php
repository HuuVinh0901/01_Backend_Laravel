<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    protected $fillable = ['category_name', 'description'];
    public function attributes()
    {
        return $this->hasMany(Attributes::class, 'category_id', 'id');
    }
}
