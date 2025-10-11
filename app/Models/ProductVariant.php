<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Language translation support
use App\Helpers\TranslationHelper;
use Illuminate\Support\Facades\App;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'type',
        'name',
       
        'price',
        'inventory',
        'image',
    ];

    // ✅ Reverse relation
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Boot method for automatic translation
     */
    protected static function boot()
    {
        parent::boot();

        // Translate fields automatically on create
        static::creating(function ($model) {
            if (is_string($model->name) || !is_array($model->name)) {
                $model->name = TranslationHelper::translateToArabic($model->name);
            }
            if (is_string($model->type) || !is_array($model->type)) {
                $model->type = TranslationHelper::translateToArabic($model->type);
            }
        });

        // Translate fields automatically on update
        static::updating(function ($model) {
            if (is_string($model->name) || !is_array($model->name)) {
                $model->name = TranslationHelper::translateToArabic($model->name);
            }
            if (is_string($model->type) || !is_array($model->type)) {
                $model->type = TranslationHelper::translateToArabic($model->type);
            }
        });
    }

    protected $casts = [
        'name' => 'array',
        'type' => 'array',
    ];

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
