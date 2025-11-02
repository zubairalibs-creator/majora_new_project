<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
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

    protected $casts = [
        'type' => 'array',
        'name' => 'array',
    ];

    /**
     * Relationship — each variant belongs to a Product
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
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
        static::creating(function ($model) {
            $model->applyTranslation();
        });

        static::updating(function ($model) {
            $model->applyTranslation();
        });
    }

    /**
     * Apply translation helper when saving
     */
    protected function applyTranslation()
    {
        foreach (['type', 'name'] as $field) {
            $value = $this->$field ?? null;

            // Skip if already stored as translation array
            if (is_array($value) && isset($value['en'], $value['ar']))
                continue;

            // Skip if empty
            if (empty($value))
                continue;

            // Convert plain string into EN+AR array
            $this->$field = TranslationHelper::translateToArabic($value);
        }
    }

    /**
     * Return translated value based on current locale
     */
    public function getTypeAttribute($value)
    {
        if (is_null($value))
            return null;
        $decoded = is_array($value) ? $value : json_decode($value, true);
        $locale = App::getLocale();
        return $decoded[$locale] ?? $decoded['en'] ?? null;
    }

    public function getNameAttribute($value)
    {
        if (is_null($value))
            return null;
        $decoded = is_array($value) ? $value : json_decode($value, true);
        $locale = App::getLocale();
        return $decoded[$locale] ?? $decoded['en'] ?? null;
    }
}
