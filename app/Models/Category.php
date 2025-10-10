<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    // Mass assignable fields
    protected $fillable = [
        'business_id',
        'parent_id',
        'category',
        'image',
        'status',
    ];

    /**
     * Parent category relationship
     */
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /**
     * Products Many-to-Many relationship
     */
public function products() {
    return $this->belongsToMany(Product::class);
}








    /**
     * Set default business_id if null
     */
    protected static function booted()
    {
        static::creating(function ($category) {
            if (!$category->business_id) {
                $category->business_id = auth()->user()->business_id ?? 1;
            }
        });
    }
}
