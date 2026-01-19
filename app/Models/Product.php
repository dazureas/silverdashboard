<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'category', 'silver_type', 'description', 'photo_path'];

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }
}
