<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
class Product extends Model
{
    //Ghi nhận việc xóa sản phẩm
    use SoftDeletes, HasFactory, Notifiable;
    protected $fillable = ['uuid', 'category_id', 'product_name', 'image', 'price', 'quantity', 'description'];

    public function category()
    {
        return $this->belongsTo(Categories::class, 'category_id');
    }
    public function attributeValues()
    {
        return $this->hasMany(ProductAttributeValue::class, 'product_id');
    }
    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }
}
