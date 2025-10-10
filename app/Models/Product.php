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
     * Mass assignable attributes
     */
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

    /**
     * Automatically cast JSON columns to array
     */
    protected $casts = [
        'title' => 'array',
        'description' => 'array',
    ];

    /**
     * Relationships
     */

    // Product belongs to many categories
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    // Product has many variants
    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    /**
     * Boot method for automatic translation
     */
    protected static function boot()
    {
        parent::boot();

        // Translate fields automatically on create
        static::creating(function ($model) {
            if (is_string($model->title)) {
                $model->title = TranslationHelper::translateToArabic($model->title);
            }

            if (is_string($model->description)) {
                $model->description = TranslationHelper::translateToArabic($model->description);
            }
        });

        // Translate fields automatically on update
        static::updating(function ($model) {
            if (is_string($model->title)) {
                $model->title = TranslationHelper::translateToArabic($model->title);
            }

            if (is_string($model->description)) {
                $model->description = TranslationHelper::translateToArabic($model->description);
            }
        });
    }

    /**
     * Automatically return translated value based on current locale
     */
    public function getAttributeValue($key)
    {
        $value = parent::getAttributeValue($key);

        // If field is an array (i.e., translated), return value by locale
        if (is_array($value)) {
            $locale = App::getLocale();
            return $value[$locale] ?? $value['en'] ?? null;
        }

        return $value;
    }
}
