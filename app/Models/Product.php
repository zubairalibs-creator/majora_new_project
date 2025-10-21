<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Language translation support
use App\Helpers\TranslationHelper;
use Illuminate\Support\Facades\App;

class Product extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'title',
        'price',
        'is_coupon',
        'process',
        'length',
        'width',
        'height',
        'description',
        'brand_id',
    ];

    /**
     * Cast attributes to native types.
     * These fields will store JSON data for multilingual support.
     */
    protected $casts = [
        'title' => 'array',
        'description' => 'array',
        'process' => 'array',
    ];

    /**
     * Relationships
     */
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    public function faqs()
    {
        return $this->hasMany(ProductFaq::class, 'product_id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Boot method for automatic translation before create/update.
     */
    protected static function boot()
    {
        parent::boot();

        // Translate automatically on create
        static::creating(function ($model) {
            $model->applyTranslation();
        });

        // Translate automatically on update
        static::updating(function ($model) {
            $model->applyTranslation();
        });
    }

    /**
     * Apply translation to all translatable fields.
     */
    protected function applyTranslation()
    {
        $translatableFields = ['title', 'description', 'process', 'variety'];

        foreach ($translatableFields as $field) {
            if (isset($this->$field) && is_string($this->$field)) {
                $this->$field = TranslationHelper::translateToArabic($this->$field);
            }
        }
    }

    /**
     * Automatically return translated value based on current locale.
     */
    public function getAttributeValue($key)
    {
        $value = parent::getAttributeValue($key);

        // If field is an array (translated), return current locale's value
        if (is_array($value)) {
            $locale = App::getLocale();
            return $value[$locale] ?? $value['en'] ?? null;
        }

        return $value;
    }
}
