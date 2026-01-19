<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $fillable = ['product_id', 'weight_gram', 'sku'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function serialItems()
    {
        return $this->hasMany(SerialItem::class);
    }
}
