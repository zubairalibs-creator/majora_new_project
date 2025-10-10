<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'price',
        'is_coupon',
        'process',
        'variety',
        'length',
        'width',
        'height',
        'description',
    ];

public function categories() {
    return $this->belongsToMany(Category::class);
}



public function variants()
{
    return $this->hasMany(ProductVariant::class);
}


}
