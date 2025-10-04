<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'business_id',
        'parent_id',
        'category',
        'image',
        'status',
    ];

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Default business_id agar null ho
    protected static function booted()
    {
        static::creating(function ($category) {
            if (!$category->business_id) {
                $category->business_id = auth()->user()->business_id ?? 1;
            }
        });
    }
}
